enum OrderStatus {
  preparing,
  sent,
  received,
}

enum PaymentStatus {
  paid,
  unpaid,
}

/// One book inside an order, with its own return date.
class OrderItemModel {
  final int bookId;
  final String bookTitle;
  final int quantity;
  final double unitPrice;
  final DateTime returnDate;

  OrderItemModel({
    required this.bookId,
    required this.bookTitle,
    required this.quantity,
    required this.unitPrice,
    required this.returnDate,
  });

  /// Days left until the return date (negative = late).
  int get daysLeft {
    final now = DateTime.now();
    final today = DateTime(now.year, now.month, now.day);
    return returnDate.difference(today).inDays;
  }

  factory OrderItemModel.fromJson(Map<String, dynamic> json) {
    return OrderItemModel(
      bookId: json['book_id'],
      bookTitle: json['book']?['title'] ?? '',
      quantity: json['quantity'],
      unitPrice: (json['unit_price'] as num).toDouble(),
      returnDate: DateTime.parse(json['return_date']),
    );
  }
}

class OrderModel {
  final int id;
  final List<OrderItemModel> items;
  final double totalPrice;
  final String paymentMethod;
  final OrderStatus status;
  final PaymentStatus paymentStatus;
  final DateTime orderDate;

  OrderModel({
    required this.id,
    required this.items,
    required this.totalPrice,
    required this.paymentMethod,
    required this.status,
    required this.paymentStatus,
    required this.orderDate,
  });

  /// All book titles of the order in one line.
  String get bookTitle => items.map((i) => i.bookTitle).join('، ');

  int get quantity => items.fold(0, (sum, i) => sum + i.quantity);

  String get statusText {
    switch (status) {
      case OrderStatus.preparing:
        return 'قيد التحضير';
      case OrderStatus.sent:
        return 'تم الارسال';
      case OrderStatus.received:
        return 'مستلمة';
    }
  }

  String get paymentStatusText {
    switch (paymentStatus) {
      case PaymentStatus.paid:
        return 'مدفوعة';
      case PaymentStatus.unpaid:
        return 'غير مدفوعة';
    }
  }

  factory OrderModel.fromJson(Map<String, dynamic> json) {
    return OrderModel(
      id: json['id'],
      items: (json['items'] as List? ?? [])
          .map((i) => OrderItemModel.fromJson(i))
          .toList(),
      totalPrice: (json['total_price'] as num).toDouble(),
      paymentMethod: json['payment_method'] ?? '',
      status: OrderStatus.values.byName(json['status']),
      paymentStatus: PaymentStatus.values.byName(json['payment_status']),
      orderDate: DateTime.parse(json['created_at']),
    );
  }
}
