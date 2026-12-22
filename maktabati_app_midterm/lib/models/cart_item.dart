import 'book_model.dart';

/// A book in the cart before the order is sent.
class CartItem {
  final BookModel book;
  final int quantity;
  final DateTime returnDate;

  CartItem({required this.book, required this.quantity, required this.returnDate});

  double get subtotal => book.price * quantity;
}
