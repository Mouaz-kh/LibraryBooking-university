import 'package:flutter/foundation.dart';

/// Address of the Laravel backend (makktabti_Backend).
///
/// - Android emulator: 10.0.2.2 is the PC that runs the emulator.
/// - Windows / web / iOS simulator: 127.0.0.1.
/// - Real phone: put the PC's Wi-Fi IP here (e.g. http://192.168.1.5:8001/api)
///   and run the backend with: php artisan serve --host=0.0.0.0 --port=8001 --no-reload
class ApiConfig {
  static String get baseUrl {
    if (!kIsWeb && defaultTargetPlatform == TargetPlatform.android) {
      return 'http://10.0.2.2:8001/api';
    }
    return 'http://127.0.0.1:8001/api';
  }
}
