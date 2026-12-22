import 'package:flutter/material.dart';
import 'package:intl/intl.dart';
import '../models/book_model.dart';
import '../models/cart_item.dart';
import '../models/category_model.dart';
import '../models/notification_model.dart';
import '../models/order_model.dart';
import '../models/wallet_transaction_model.dart';
import '../services/api_service.dart';

class LibraryProvider extends ChangeNotifier {
  // same limits as the backend (WalletController)
  static const double maxDepositPerOperation = 50000;
  static const double maxWalletBalance = 150000;

  List<BookModel> _books = [];
  List<CategoryModel> _categories = [];
  List<OrderModel> _orders = [];
  List<NotificationModel> _notifications = [];
  List<WalletTransactionModel> _transactions = [];
  final List<CartItem> _cart = [];

  int? _selectedCategoryId; // null = all categories
  String _searchQuery = '';
  double _walletBalance = 0;
  int _unreadNotifications = 0;
  bool _isLoading = false;
  String? _errorMessage;

  List<BookModel> get books => List.unmodifiable(_books);
  List<CategoryModel> get categories => List.unmodifiable(_categories);
  List<OrderModel> get orders => List.unmodifiable(_orders);
  List<NotificationModel> get notifications => List.unmodifiable(_notifications);
  List<WalletTransactionModel> get transactions => List.unmodifiable(_transactions);
  List<CartItem> get cart => List.unmodifiable(_cart);
  int? get selectedCategoryId => _selectedCategoryId;
  String get searchQuery => _searchQuery;
  double get walletBalance => _walletBalance;
  int get unreadNotifications => _unreadNotifications;
  bool get isLoading => _isLoading;
  String? get errorMessage => _errorMessage;

  int get cartCount => _cart.length;
  double get cartTotal => _cart.fold(0, (sum, item) => sum + item.subtotal);

  /// Available books filtered by the selected category and the search text.
  List<BookModel> get filteredAvailableBooks {
    final query = _searchQuery.trim().toLowerCase();

    return _books.where((book) {
      if (!book.isAvailable) return false;

      final matchesCategory =
          _selectedCategoryId == null || book.categoryId == _selectedCategoryId;

      final matchesSearch = query.isEmpty ||
          book.title.toLowerCase().contains(query) ||
          book.category.toLowerCase().contains(query) ||
          book.author.toLowerCase().contains(query);

      return matchesCategory && matchesSearch;
    }).toList();
  }

  /// The newest order that is not received yet.
  OrderModel? get activeOrder {
    for (final order in _orders) {
      if (order.status != OrderStatus.received) return order;
    }
    return null;
  }

  void setCategory(int? categoryId) {
    _selectedCategoryId = categoryId;
    notifyListeners();
  }

  void setSearchQuery(String query) {
    _searchQuery = query;
    notifyListeners();
  }

  // ---------------- Loading data ----------------

  /// Everything the home screen needs, after login.
  Future<void> loadHome() async {
    _isLoading = true;
    _errorMessage = null;
    notifyListeners();
    try {
      final results = await Future.wait([
        ApiService.get('books'),
        ApiService.get('categories'),
      ]);
      _books = (results[0]['data'] as List).map((b) => BookModel.fromJson(b)).toList();
      _categories =
          (results[1]['data'] as List).map((c) => CategoryModel.fromJson(c)).toList();
      await Future.wait([loadOrders(), loadWallet(), loadNotifications()]);
    } on ApiException catch (e) {
      _errorMessage = e.message;
    } finally {
      _isLoading = false;
      notifyListeners();
    }
  }

  Future<void> loadBooks() async {
    final response = await ApiService.get('books');
    _books = (response['data'] as List).map((b) => BookModel.fromJson(b)).toList();
    notifyListeners();
  }

  Future<void> loadOrders() async {
    final response = await ApiService.get('orders');
    _orders = (response['data'] as List).map((o) => OrderModel.fromJson(o)).toList();
    notifyListeners();
  }

  Future<void> loadWallet() async {
    final response = await ApiService.get('wallet');
    _walletBalance = (response['data']['balance'] as num).toDouble();
    _transactions = (response['data']['transactions'] as List)
        .map((t) => WalletTransactionModel.fromJson(t))
        .toList();
    notifyListeners();
  }

  Future<void> loadNotifications() async {
    final response = await ApiService.get('notifications');
    _notifications =
        (response['data'] as List).map((n) => NotificationModel.fromJson(n)).toList();
    _unreadNotifications = response['unread_count'] ?? 0;
    notifyListeners();
  }

  Future<void> markNotificationsRead() async {
    for (final n in _notifications.where((n) => !n.isRead)) {
      await ApiService.patch('notifications/${n.id}/read');
    }
    _unreadNotifications = 0;
    notifyListeners();
  }

  // ---------------- Cart & orders ----------------

  /// Adds a book to the cart (or replaces it if it is already there).
  String? addToCart(BookModel book, int quantity, DateTime returnDate) {
    if (quantity <= 0 || quantity > book.availableQuantity) {
      return 'الكمية المطلوبة غير متوفرة حالياً';
    }
    _cart.removeWhere((item) => item.book.id == book.id);
    _cart.add(CartItem(book: book, quantity: quantity, returnDate: returnDate));
    notifyListeners();
    return null;
  }

  void removeFromCart(int bookId) {
    _cart.removeWhere((item) => item.book.id == bookId);
    notifyListeners();
  }

  /// Sends the whole cart as one order. paymentMethod: "wallet" or "cash".
  /// Returns null on success, or an error message.
  Future<String?> placeOrder({
    required String address,
    required String paymentMethod,
  }) async {
    if (_cart.isEmpty) return 'السلة فارغة';
    if (address.trim().isEmpty) return 'يرجى إدخال عنوان التوصيل';
    if (paymentMethod == 'wallet' && _walletBalance < cartTotal) {
      return 'رصيد المحفظة غير كافٍ لإتمام الدفع';
    }

    try {
      await ApiService.post('orders', {
        'delivery_address': address.trim(),
        'payment_method': paymentMethod,
        'items': _cart
            .map((item) => {
                  'book_id': item.book.id,
                  'quantity': item.quantity,
                  'return_date': DateFormat('yyyy-MM-dd').format(item.returnDate),
                })
            .toList(),
      });
      _cart.clear();
      await Future.wait([loadOrders(), loadWallet(), loadBooks()]);
      return null;
    } on ApiException catch (e) {
      return e.message;
    }
  }

  /// The borrower confirms that a sent order was received.
  Future<String?> confirmReceived(OrderModel order) async {
    try {
      await ApiService.patch('orders/${order.id}/status', {'status': 'received'});
      await loadOrders();
      return null;
    } on ApiException catch (e) {
      return e.message;
    }
  }

  // ---------------- Wallet ----------------

  String validateWalletAmount({required double amount, required bool isDeposit}) {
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
    } else if (amount > _walletBalance) {
      return 'رصيد المحفظة غير كافٍ لطلب السحب';
    }
    return '';
  }

  /// Deposit or withdraw. Returns '' on success, or an error message.
  Future<String> requestWalletOperation({
    required double amount,
    required bool isDeposit,
  }) async {
    final validationError = validateWalletAmount(amount: amount, isDeposit: isDeposit);
    if (validationError.isNotEmpty) return validationError;

    try {
      await ApiService.post(isDeposit ? 'wallet/deposit' : 'wallet/withdraw', {'amount': amount});
      await loadWallet();
      return '';
    } on ApiException catch (e) {
      return e.message;
    }
  }

  /// Clears everything when the user logs out.
  void reset() {
    _books = [];
    _categories = [];
    _orders = [];
    _notifications = [];
    _transactions = [];
    _cart.clear();
    _selectedCategoryId = null;
    _searchQuery = '';
    _walletBalance = 0;
    _unreadNotifications = 0;
    _errorMessage = null;
    notifyListeners();
  }
}
