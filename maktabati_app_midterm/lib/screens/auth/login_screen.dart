import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../core/theme/app_colors.dart';
import '../../providers/auth_provider.dart';
import '../borrower/borrower_home_screen.dart';

class LoginScreen extends StatefulWidget {
  const LoginScreen({super.key});

  @override
  State<LoginScreen> createState() => _LoginScreenState();
}

class _LoginScreenState extends State<LoginScreen> {
  final TextEditingController nameController = TextEditingController();
  final TextEditingController phoneController = TextEditingController();
  final TextEditingController passwordController = TextEditingController();

  bool isLoginMode = true;

  @override
  void dispose() {
    nameController.dispose();
    phoneController.dispose();
    passwordController.dispose();
    super.dispose();
  }

  void handleSubmit() {
    final authProvider = context.read<AuthProvider>();

    if (isLoginMode) {
      final success = authProvider.loginWithPhone(
        phoneController.text,
        passwordController.text,
      );
      if (!success) {
        showMessage('تحقق من رقم الموبايل وكلمة المرور أو جرّب الدخول السريع');
      }
    } else {
      final success = authProvider.register(
        name: nameController.text,
        phone: phoneController.text,
        password: passwordController.text,
      );

      if (!success) {
        showMessage('يرجى تعبئة الحقول أو التأكد من أن رقم الموبايل غير مسجل مسبقاً');
      }
    }
  }

  void showMessage(String message) {
    ScaffoldMessenger.of(context).showSnackBar(
      SnackBar(
        content: Text(message),
        backgroundColor: AppColors.primary,
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    final authProvider = context.watch<AuthProvider>();

    if (authProvider.isLoggedIn) {
      return const BorrowerHomeScreen();
    }

    return Scaffold(
      body: SafeArea(
        child: SingleChildScrollView(
          padding: const EdgeInsets.all(24),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.stretch,
            children: [
              const SizedBox(height: 24),
              Center(
                child: Container(
                  padding: const EdgeInsets.all(18),
                  decoration: BoxDecoration(
                    color: AppColors.primary,
                    borderRadius: BorderRadius.circular(20),
                  ),
                  child: const Icon(
                    Icons.menu_book_rounded,
                    size: 48,
                    color: AppColors.accent,
                  ),
                ),
              ),
              const SizedBox(height: 16),
              const Text(
                'مكتبتي',
                textAlign: TextAlign.center,
                style: TextStyle(
                  fontSize: 28,
                  fontWeight: FontWeight.bold,
                  color: AppColors.primary,
                ),
              ),
              const SizedBox(height: 6),
              Text(
                isLoginMode
                    ? 'سجّل دخولك برقم الموبايل للمتابعة'
                    : 'أنشئ حسابك الجديد برقم الموبايل',
                textAlign: TextAlign.center,
                style: const TextStyle(
                  fontSize: 15,
                  color: AppColors.textSecondary,
                ),
              ),
              const SizedBox(height: 28),
              if (!isLoginMode) ...[
                TextField(
                  controller: nameController,
                  decoration: const InputDecoration(
                    labelText: 'الاسم الكامل',
                    prefixIcon: Icon(Icons.person_outline),
                  ),
                ),
                const SizedBox(height: 14),
              ],
              TextField(controller: phoneController,
                keyboardType: TextInputType.phone,
                decoration: const InputDecoration(
                  labelText: 'رقم الموبايل',
                  prefixIcon: Icon(Icons.phone_android_rounded),
                ),
              ),
              const SizedBox(height: 14),
              TextField(
                controller: passwordController,
                obscureText: true,
                decoration: const InputDecoration(
                  labelText: 'كلمة المرور',
                  prefixIcon: Icon(Icons.lock_outline),
                ),
              ),
              const SizedBox(height: 24),
              ElevatedButton(
                onPressed: handleSubmit,
                child: Text(isLoginMode ? 'تسجيل الدخول' : 'إنشاء الحساب'),
              ),
              const SizedBox(height: 12),
              TextButton(
                onPressed: () {
                  setState(() => isLoginMode = !isLoginMode);
                },
                child: Text(
                  isLoginMode
                      ? 'ليس لديك حساب؟ أنشئ حساباً جديداً'
                      : 'لديك حساب بالفعل؟ سجّل دخولك',
                  style: const TextStyle(color: AppColors.primary),
                ),
              ),
              const SizedBox(height: 20),
              const Divider(),
              const SizedBox(height: 10),
              OutlinedButton.icon(
                onPressed: authProvider.quickLoginBorrower,
                icon: const Icon(Icons.person, size: 18),
                label: const Text('دخول سريع كمستخدم (0912345678)'),
                style: OutlinedButton.styleFrom(
                  foregroundColor: AppColors.primary,
                  side: const BorderSide(color: AppColors.primary),
                  padding: const EdgeInsets.symmetric(vertical: 12),
                  shape: RoundedRectangleBorder(
                    borderRadius: BorderRadius.circular(12),
                  ),
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }
}