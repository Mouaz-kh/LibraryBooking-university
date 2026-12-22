import 'package:flutter/material.dart';
import '../models/book_model.dart';
import '../models/order_model.dart';
import '../models/user_model.dart';
import '../services/mock_data_service.dart';

class WalletTransactionItem {
  final String id;
  final String title;
  final double amount;
  final bool isCredit;
  final String note;
  final DateTime date;

  WalletTransactionItem({
    required this.id,
    required this.title,
    required this.amount,
    required this.isCredit,
    required this.note,
    required this.date,
  });
}

class LibraryProvider extends ChangeNotifier {
  static const double maxDepositPerOperation = 50000;
  static const double maxWalletBalance = 150000;

  final List<BookModel> _books = MockDataService.getInitialBooks();
  final List<OrderModel> _orders = MockDataService.getInitialOrders();

  String _selectedCategory = 'الكل';
  String _searchQuery = '';
  double _walletBalance = 20000;

  final List<WalletTransactionItem> _transactions = [
    WalletTransactionItem(
      id: 't1',
      title: 'رصيد ترحيبي في المحفظة',
      amount: 20000,
      isCredit: true,
      note: 'جاهز للاستعارة',
      date: DateTime.now().subtract(const Duration(days: 2)),
    ),
  ];

  List<BookModel> get books => List.unmodifiable(_books);
  List<OrderModel> get orders => List.unmodifiable(_orders);
  String get selectedCategory => _selectedCategory;
  String get searchQuery => _searchQuery;
  double get walletBalance => _walletBalance;
  List<WalletTransactionItem> get transactions =>
      List.unmodifiable(_transactions);

  List<String> get categories => ['الكل', 'برمجة', 'علوم', 'روايات', 'تاريخ'];

  List<BookModel> get filteredAvailableBooks {
    final query = _searchQuery.trim().toLowerCase();

    return _books.where((book) {
      if (!book.isAvailable) return false;

      final matchesCategory =
          _selectedCategory == 'الكل' ||
          book.category.trim().toLowerCase() ==
              _selectedCategory.trim().toLowerCase();

      final matchesSearch =
          query.isEmpty ||
          book.title.toLowerCase().contains(query) ||
          book.category.toLowerCase().contains(query) ||
          book.author.toLowerCase().contains(query);

      return matchesCategory && matchesSearch;
    }).toList();
  }

  List<OrderModel> getOrdersForBorrower(String borrowerId) {
    return _orders.where((order) => order.borrowerId == borrowerId).toList();
  }

  OrderModel? getActiveOrderForBorrower(String borrowerId) {
    for (final order in _orders) {
      if (order.borrowerId == borrowerId &&
          order.status != OrderStatus.received) {
        return order;
      }
    }
    return null;
  }

  void setCategory(String category) {
    _selectedCategory = category;
    notifyListeners();
  }

  void setSearchQuery(String query) {
    _searchQuery = query;
    notifyListeners();
  }

  String validateWalletAmount({
    required double amount,
    required bool isDeposit,
  }) {
    if (amount <= 0) {
      return 'أدخل مبلغاً صحيحاً أكبر من صفر';
    }

    if (isDeposit) {
      if (amount > maxDepositPerOperation) {
        return 'الحد الأقصى للشحن في العملية الواحدة هو ${maxDepositPerOperation.toInt()} ل.س';
      }
      if (_walletBalance + amount > maxWalletBalance) {
        return 'الحد الأقصى لرصيد المحفظة هو ${maxWalletBalance.toInt()} ل.س';
      }
    } else {
      if (amount > _walletBalance) {
        return 'رصيد المحفظة غير كافٍ لطلب السحب';
      }
    }

    return '';
  }

  String requestWalletOperation({
    required double amount,
    required bool isDeposit,
  }) {
    final validationError = validateWalletAmount(
      amount: amount,
      isDeposit: isDeposit,
    );
    if (validationError.isNotEmpty) {
      return validationError;
    }

    if (isDeposit) {
      _walletBalance += amount;_transactions.insert(
        0,
        WalletTransactionItem(
          id: 't${_transactions.length + 1}',
          title: 'شحن رصيد عبر المكتبة',
          amount: amount,
          isCredit: true,
          note: 'عبر أمين المكتبة • مخصص للاستعارة',
          date: DateTime.now(),
        ),
      );
    } else {
      _walletBalance -= amount;
      _transactions.insert(
        0,
        WalletTransactionItem(
          id: 't${_transactions.length + 1}',
          title: 'سحب رصيد عبر المكتبة',
          amount: amount,
          isCredit: false,
          note: 'عبر أمين المكتبة • مخصوم من المحفظة',
          date: DateTime.now(),
        ),
      );
    }

    notifyListeners();
    return '';
  }

  String createOrder({
    required BookModel book,
    required int quantity,
    required DateTime returnDate,
    required UserModel borrower,
    required bool payFromWallet,
  }) {
    if (quantity <= 0 || book.availableQuantity < quantity) {
      return 'الكمية المطلوبة غير متوفرة حالياً';
    }

    final totalPrice = book.price * quantity;
    PaymentStatus paymentStatus = PaymentStatus.unpaid;

    if (payFromWallet) {
      if (_walletBalance < totalPrice) {
        return 'رصيد المحفظة غير كافٍ لإتمام الدفع';
      }
      _walletBalance -= totalPrice;
      paymentStatus = PaymentStatus.paid;
      _transactions.insert(
        0,
        WalletTransactionItem(
          id: 't${_transactions.length + 1}',
          title: 'دفع استعارة: ${book.title}',
          amount: totalPrice,
          isCredit: false,
          note: 'الكمية: $quantity',
          date: DateTime.now(),
        ),
      );
    }

    final newOrder = OrderModel(
      id: 'o${_orders.length + 1}',
      bookId: book.id,
      bookTitle: book.title,
      borrowerId: borrower.id,
      borrowerName: borrower.name,
      quantity: quantity,
      totalPrice: totalPrice,
      status: OrderStatus.preparing,
      paymentStatus: paymentStatus,
      orderDate: DateTime.now(),
      returnDate: returnDate,
    );

    _orders.insert(0, newOrder);
    notifyListeners();
    return '';
  }
}