enum OrderStatus {
  preparing,
  sent,
  received,
}

enum PaymentStatus {
  paid,
  unpaid,
}

class OrderModel {
  final String id;
  final String bookId;
  final String bookTitle;
  final String borrowerId;
  final String borrowerName;
  final int quantity;
  final double totalPrice;
  OrderStatus status;
  PaymentStatus paymentStatus;
  final DateTime orderDate;
  final DateTime returnDate;

  OrderModel({
    required this.id,
    required this.bookId,
    required this.bookTitle,
    required this.borrowerId,
    required this.borrowerName,
    required this.quantity,
    required this.totalPrice,
    required this.status,
    required this.paymentStatus,
    required this.orderDate,
    required this.returnDate,
  });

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
}