import 'dart:convert';
import 'package:http/http.dart' as http;
import '../core/api_config.dart';

/// Error with a message that can be shown to the user directly.
class ApiException implements Exception {
  final String message;
  ApiException(this.message);

  @override
  String toString() => message;
}

/// All HTTP calls to the backend go through this class.
class ApiService {
  /// Sanctum token, set after login / register.
  static String? token;

  static Map<String, String> get _headers => {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
        'Accept-Language': 'ar',
        if (token != null) 'Authorization': 'Bearer $token',
      };

  static Uri _uri(String path) => Uri.parse('${ApiConfig.baseUrl}/$path');

  static Future<dynamic> get(String path) {
    return _send(() => http.get(_uri(path), headers: _headers));
  }

  static Future<dynamic> post(String path, [Map<String, dynamic>? body]) {
    return _send(() => http.post(_uri(path), headers: _headers, body: jsonEncode(body ?? {})));
  }

  static Future<dynamic> patch(String path, [Map<String, dynamic>? body]) {
    return _send(() => http.patch(_uri(path), headers: _headers, body: jsonEncode(body ?? {})));
  }

  static Future<dynamic> _send(Future<http.Response> Function() request) async {
    final http.Response response;
    try {
      response = await request().timeout(const Duration(seconds: 15));
    } catch (_) {
      throw ApiException('تعذر الاتصال بالخادم، تأكد من تشغيل الباك إند');
    }

    dynamic body;
    try {
      // bodyBytes + utf8 so Arabic text is decoded correctly
      body = jsonDecode(utf8.decode(response.bodyBytes));
    } catch (_) {
      body = null;
    }

    if (response.statusCode >= 400) {
      throw ApiException(_errorMessage(body));
    }
    return body;
  }

  /// First validation error, or the "message" field of the response.
  static String _errorMessage(dynamic body) {
    if (body is Map) {
      final errors = body['errors'];
      if (errors is Map && errors.isNotEmpty) {
        final first = errors.values.first;
        if (first is List && first.isNotEmpty) return first.first.toString();
      }
      if (body['message'] != null) return body['message'].toString();
    }
    return 'حدث خطأ غير متوقع';
  }
}
