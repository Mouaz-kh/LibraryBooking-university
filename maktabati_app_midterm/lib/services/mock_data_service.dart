import '../models/book_model.dart';
import '../models/order_model.dart';
import '../models/user_model.dart';

class MockDataService {
  static List<UserModel> getInitialUsers() {
    return [
      UserModel(
        id: 'u1',
        name: 'محمد',
        phone: '0912345678',
      ),
    ];
  }

  static List<BookModel> getInitialBooks() {
    return [
      BookModel(
        id: 'b1',
        title: 'البرمجة للمبتدئين',
        author: 'أحمد خليل',
        category: 'برمجة',
        description:
            'دليل عملي ومبسط لفهم أساسيات البرمجة وحل المشكلات خطوة بخطوة بأسلوب سلس يناسب طلاب الجامعات.',
        price: 5000,
        rating: 4.8,
        availableQuantity: 5,
        coverUrl: '',
      ),
      BookModel(
        id: 'b2',
        title: 'أساسيات العلوم',
        author: 'د. سامر العلي',
        category: 'علوم',
        description:
            'مرجع شامل يغطي المفاهيم العلمية الحديثة في الفيزياء والكيمياء بطريقة تفاعلية وأمثلة واقعية.',
        price: 6500,
        rating: 4.6,
        availableQuantity: 3,
        coverUrl: '',
      ),
      BookModel(
        id: 'b3',
        title: 'خوارزميات وهياكل بيانات',
        author: 'م. طارق منصور',
        category: 'برمجة',
        description:
            'شرح معمّق لهياكل البيانات وتحليل الخوارزميات مع تطبيقات عملية بلغات البرمجة الحديثة.',
        price: 8000,
        rating: 4.9,
        availableQuantity: 4,
        coverUrl: '',
      ),
      BookModel(
        id: 'b4',
        title: 'ظل الريح',
        author: 'كارلوس زافون',
        category: 'روايات',
        description:
            'رواية أدبية مشوّقة تدور أحداثها حول مقبرة الكتب المنسية وسر كتاب غامض يغيّر حياة بطلها.',
        price: 4500,
        rating: 4.7,
        availableQuantity: 2,
        coverUrl: '',
      ),
      BookModel(
        id: 'b5',
        title: 'تاريخ الحضارات',
        author: 'د. ليلى حسن',
        category: 'تاريخ',
        description:
            'رحلة معرفية توثّق أبرز المحطات التاريخية وتطور العلوم والآداب عبر العصور.',
        price: 7000,
        rating: 4.5,
        availableQuantity: 3,
        coverUrl: '',
      ),
      BookModel(
        id: 'b6',
        title: 'تطوير تطبيقات الموبايل',
        author: 'م. عمر الشامي',
        category: 'برمجة',
        description:
            'كتاب تطبيقي لبناء تطبيقات الهواتف الذكية باستخدام Flutter وهندسة البرمجيات النظيفة.',
        price: 9000,
        rating: 4.9,
        availableQuantity: 6,
        coverUrl: '',
      ),
    ];
  }

  static List<OrderModel> getInitialOrders() {
    return [
      OrderModel(
        id: 'o1',
        bookId: 'b1',
        bookTitle: 'البرمجة للمبتدئين',
        borrowerId: 'u1',
        borrowerName: 'محمد',
        quantity: 1,
        totalPrice: 5000,
        status: OrderStatus.preparing,
        paymentStatus: PaymentStatus.unpaid,
        orderDate: DateTime.now().subtract(const Duration(days: 1)),
        returnDate: DateTime.now().add(const Duration(days: 6)),
      ),
    ];
  }
}