import 'package:flutter_test/flutter_test.dart';
import 'package:maktabati_app/main.dart';

void main() {
  testWidgets('Maktabati app loads', (WidgetTester tester) async {
    await tester.pumpWidget(const MaktabatiApp());
    expect(find.text('مكتبتي'), findsWidgets);
  });
}