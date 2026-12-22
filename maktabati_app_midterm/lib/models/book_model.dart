class BookModel {
  final int id;
  final String title;
  final String author;
  final int categoryId;
  final String category;
  final String categoryIcon;
  final String description;
  final double price;
  final int availableQuantity;
  final String coverUrl;

  BookModel({
    required this.id,
    required this.title,
    required this.author,
    required this.categoryId,
    required this.category,
    required this.categoryIcon,
    required this.description,
    required this.price,
    required this.availableQuantity,
    required this.coverUrl,
  });

  bool get isAvailable => availableQuantity > 0;

  factory BookModel.fromJson(Map<String, dynamic> json) {
    final category = json['category'] as Map<String, dynamic>?;
    return BookModel(
      id: json['id'],
      title: json['title'] ?? '',
      author: json['author'] ?? '',
      categoryId: json['category_id'],
      category: category?['name'] ?? '',
      categoryIcon: category?['icon'] ?? '',
      description: json['description'] ?? '',
      price: (json['price'] as num).toDouble(),
      availableQuantity: json['available_quantity'] ?? 0,
      coverUrl: json['cover_image'] ?? '',
    );
  }
}
