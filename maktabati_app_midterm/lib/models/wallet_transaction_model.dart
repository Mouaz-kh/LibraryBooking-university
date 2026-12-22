class WalletTransactionModel {
  final int id;
  final String type; // deposit | withdraw | payment
  final double amount;
  final bool isCredit;
  final String note;
  final DateTime date;

  WalletTransactionModel({
    required this.id,
    required this.type,
    required this.amount,
    required this.isCredit,
    required this.note,
    required this.date,
  });

  String get title {
    switch (type) {
      case 'deposit':
        return 'شحن رصيد';
      case 'withdraw':
        return 'سحب رصيد';
      default:
        return 'دفع طلب استعارة';
    }
  }

  factory WalletTransactionModel.fromJson(Map<String, dynamic> json) {
    return WalletTransactionModel(
      id: json['id'],
      type: json['type'],
      amount: (json['amount'] as num).toDouble(),
      isCredit: json['is_credit'] ?? false,
      note: json['note'] ?? '',
      date: DateTime.parse(json['created_at']),
    );
  }
}
