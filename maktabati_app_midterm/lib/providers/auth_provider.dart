import 'package:flutter/material.dart';
import '../models/user_model.dart';
import '../services/api_service.dart';

class AuthProvider extends ChangeNotifier {
  UserModel? _currentUser;
  bool _isLoading = false;

  UserModel? get currentUser => _currentUser;
  bool get isLoggedIn => _currentUser != null;
  bool get isLoading => _isLoading;

  /// Returns null on success, or an error message.
  Future<String?> loginWithPhone(String phone, String password) {
    if (phone.trim().isEmpty || password.trim().isEmpty) {
      return Future.value('يرجى إدخال رقم الموبايل وكلمة المرور');
    }
    return _authenticate('auth/login', {
      'phone': phone.trim(),
      'password': password,
    });
  }

  /// Register with the mobile number. Returns null on success, or an error message.
  Future<String?> register({
    required String name,
    required String phone,
    required String password,
  }) {
    if (name.trim().isEmpty || phone.trim().isEmpty || password.trim().isEmpty) {
      return Future.value('يرجى تعبئة جميع الحقول');
    }
    return _authenticate('auth/register', {
      'name': name.trim(),
      'phone': phone.trim(),
      'password': password,
      'password_confirmation': password,
    });
  }

  Future<String?> _authenticate(String path, Map<String, dynamic> body) async {
    _isLoading = true;
    notifyListeners();
    try {
      final response = await ApiService.post(path, body);
      ApiService.token = response['data']['token'];
      _currentUser = UserModel.fromJson(response['data']['user']);
      return null;
    } on ApiException catch (e) {
      return e.message;
    } finally {
      _isLoading = false;
      notifyListeners();
    }
  }

  Future<void> logout() async {
    try {
      await ApiService.post('auth/logout');
    } on ApiException {
      // the token is dropped locally anyway
    }
    ApiService.token = null;
    _currentUser = null;
    notifyListeners();
  }
}
