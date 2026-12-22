import 'package:flutter/material.dart';
import 'package:intl/intl.dart';
import 'package:provider/provider.dart';
import '../../core/theme/app_colors.dart';
import '../../providers/auth_provider.dart';
import '../../providers/library_provider.dart';

/// The cart: several books (each with its own return date) sent as one order,
/// with the delivery address and the payment method.
class CartScreen extends StatefulWidget {
  const CartScreen({super.key});

  @override
  State<CartScreen> createState() => _CartScreenState();
}

class _CartScreenState extends State<CartScreen> {
  late final TextEditingController addressController;
  String paymentMethod = 'wallet'; // wallet | cash
  bool isSending = false;

  @override
  void initState() {
    super.initState();
    final user = context.read<AuthProvider>().currentUser;
    addressController = TextEditingController(text: user?.address ?? '');
  }

  @override
  void dispose() {
    addressController.dispose();
    super.dispose();
  }

  Future<void> sendOrder() async {
    setState(() => isSending = true);
    final error = await context.read<LibraryProvider>().placeOrder(
          address: addressController.text,
          paymentMethod: paymentMethod,
        );
    if (!mounted) return;
    setState(() => isSending = false);

    if (error != null) {
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(error)));
      return;
    }
    ScaffoldMessenger.of(context).showSnackBar(
      const SnackBar(content: Text('تم إرسال طلب الاستعارة بحالة: قيد التحضير')),
    );
    Navigator.pop(context);
  }

  @override
  Widget build(BuildContext context) {
    final libraryProvider = context.watch<LibraryProvider>();
    final cart = libraryProvider.cart;
    final dateFormat = DateFormat('yyyy/MM/dd');

    return Scaffold(
      appBar: AppBar(title: const Text('سلة الاستعارة')),
      body: cart.isEmpty
          ? const Center(
              child: Text(
                'السلة فارغة، أضف كتباً من صفحة الكتاب',
                style: TextStyle(fontSize: 16, color: AppColors.textSecondary),
              ),
            )
          : ListView(
              padding: const EdgeInsets.all(16),
              children: [
                ...cart.map(
                  (item) => Container(
                    margin: const EdgeInsets.only(bottom: 10),
                    padding: const EdgeInsets.all(14),
                    decoration: BoxDecoration(
                      color: AppColors.surface,
                      borderRadius: BorderRadius.circular(14),
                      border: Border.all(color: AppColors.border),
                    ),
                    child: Row(
                      children: [
                        Expanded(
                          child: Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: [
                              Text(
                                item.book.title,
                                style: const TextStyle(
                                  fontWeight: FontWeight.bold,
                                  fontSize: 15,
                                ),
                              ),
                              const SizedBox(height: 4),
                              Text(
                                'الكمية: ${item.quantity}  •  ${item.subtotal.toInt()} ل.س',
                                style: const TextStyle(
                                  fontSize: 13,
                                  color: AppColors.textSecondary,
                                ),
                              ),
                              Text(
                                'موعد الإرجاع: ${dateFormat.format(item.returnDate)}',
                                style: const TextStyle(
                                  fontSize: 13,
                                  color: AppColors.textSecondary,
                                ),
                              ),
                            ],
                          ),
                        ),
                        IconButton(
                          onPressed: () => libraryProvider.removeFromCart(item.book.id),
                          icon: const Icon(Icons.delete_outline, color: AppColors.error),
                        ),
                      ],
                    ),
                  ),
                ),
                const SizedBox(height: 10),
                TextField(
                  controller: addressController,
                  decoration: const InputDecoration(
                    labelText: 'عنوان التوصيل',
                    prefixIcon: Icon(Icons.location_on_outlined),
                  ),
                ),
                const SizedBox(height: 14),
                Container(
                  padding: const EdgeInsets.all(14),
                  decoration: BoxDecoration(
                    color: AppColors.surface,
                    borderRadius: BorderRadius.circular(14),
                    border: Border.all(color: AppColors.border),
                  ),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Row(
                        mainAxisAlignment: MainAxisAlignment.spaceBetween,
                        children: [
                          const Text(
                            'طريقة الدفع',
                            style: TextStyle(fontWeight: FontWeight.bold, fontSize: 15),
                          ),
                          Text(
                            'رصيدك: ${libraryProvider.walletBalance.toInt()} ل.س',
                            style: const TextStyle(
                              color: AppColors.accent,
                              fontWeight: FontWeight.bold,
                              fontSize: 13,
                            ),
                          ),
                        ],
                      ),
                      const SizedBox(height: 8),
                      RadioListTile<String>(
                        value: 'wallet',
                        groupValue: paymentMethod,
                        onChanged: (v) => setState(() => paymentMethod = v!),
                        title: const Text('الدفع من المحفظة (مدفوعة فوراً)'),
                        contentPadding: EdgeInsets.zero,
                      ),
                      RadioListTile<String>(
                        value: 'cash',
                        groupValue: paymentMethod,
                        onChanged: (v) => setState(() => paymentMethod = v!),
                        title: const Text('الدفع عند الاستلام (غير مدفوعة)'),
                        contentPadding: EdgeInsets.zero,
                      ),
                    ],
                  ),
                ),
                const SizedBox(height: 20),
                ElevatedButton(
                  onPressed: isSending ? null : sendOrder,
                  child: isSending
                      ? const SizedBox(
                          width: 22,
                          height: 22,
                          child: CircularProgressIndicator(
                            strokeWidth: 2.5,
                            color: Colors.white,
                          ),
                        )
                      : Text('إرسال الطلب (${libraryProvider.cartTotal.toInt()} ل.س)'),
                ),
              ],
            ),
    );
  }
}
