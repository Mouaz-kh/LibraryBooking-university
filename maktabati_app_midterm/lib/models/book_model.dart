class BookModel {
  final String id;
  final String title;
  final String author;
  final String category;
  final String description;
  final double price;
  final double rating;
  int availableQuantity;
  final String coverUrl;

  BookModel({
    required this.id,
    required this.title,
    required this.author,
    required this.category,
    required this.description,
    required this.price,
    required this.rating,
    required this.availableQuantity,
    required this.coverUrl,
  });

  bool get isAvailable => availableQuantity > 0;
}