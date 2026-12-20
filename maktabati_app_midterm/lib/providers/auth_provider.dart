import 'package:flutter/material.dart';
import '../models/user_model.dart';
import '../services/mock_data_service.dart';

class AuthProvider extends ChangeNotifier {
  final List<UserModel> _users = MockDataService.getInitialUsers();
  UserModel? _currentUser;

  UserModel? get currentUser => _currentUser;
  bool get isLoggedIn => _currentUser != null;

  bool loginWithPhone(String phone, String password) {
    final cleanPhone = phone.trim();
    if (cleanPhone.isEmpty || password.trim().isEmpty) {
      return false;
    }

    for (final user in _users) {
      if (user.phone == cleanPhone) {
        _currentUser = user;
        notifyListeners();
        return true;
      }
    }
    return false;
  }

  void quickLoginBorrower() {
    _currentUser = _users.first;
    notifyListeners();
  }

  bool register({
    required String name,
    required String phone,
    required String password,
  }) {
    final cleanName = name.trim();
    final cleanPhone = phone.trim();
    if (cleanName.isEmpty || cleanPhone.isEmpty || password.trim().isEmpty) {
      return false;
    }

    final alreadyExists = _users.any((u) => u.phone == cleanPhone);
    if (alreadyExists) {
      return false;
    }

    final newUser = UserModel(
      id: 'u${_users.length + 1}',
      name: cleanName,
      phone: cleanPhone,
    );

    _users.add(newUser);
    _currentUser = newUser;
    notifyListeners();
    return true;
  }

  void logout() {
    _currentUser = null;
    notifyListeners();
  }
}