# Smart Shop POS

A professional, feature-rich, and lightweight PHP-based Point of Sale (POS) and Store Management System designed specifically for retail outlets, supermarkets, boutiques, and small-to-medium enterprises. Powered by a modern, high-performance UI using Tailwind CSS, vanilla JavaScript, and a robust MySQL/MariaDB backend, **Smart Shop POS** seamlessly supports bilingual operations (Arabic and French) with an elegant RTL layout.

---

## 🌟 Key Features

### 1. Unified Point of Sale (POS) Terminal
*   **Hybrid Barcode Scanning:** Fully supports physical USB/Bluetooth handheld barcode scanners (supporting keyboard emulation layouts such as QWERTY and AZERTY) and real-time smartphone/webcam camera scanning via advanced ZXing decoding library.
*   **Intuitive Touch Interface:** Clean grid view displaying categorized products with real-time stock-level warning badges (e.g., green for sufficient stock, orange for low stock, and blinking red for critical stock).
*   **Automated Delivery & Shipping Integration:** Smart automatic shipping rate calculator based on location rules (inside/outside city) with custom text field entries.
*   **Flexible Discount Mechanisms:** Apply custom percentage or absolute currency discounts directly to shopping carts with real-time recalculations.
*   **Dual Customer Screens:** Dedicated customer-facing display mode (`customer_display.php`) perfect for dual-monitor setups to show active shopping lists, prices, and changes in real-time.

### 2. Billing & Multi-Format Invoice Generation
*   **Standard A4 PDF Invoices:** Clean, modern layouts styled directly via Tailwind and compiled dynamically using HTML5/CSS canvas and jsPDF.
*   **Thermal Receipt Printing (80mm):** Optimized high-contrast thermal receipt layouts featuring system-generated barcodes, clear line-item listings, tax configurations, change-due values, and a beautiful custom thanks footer.
*   **Exportable Formats:** Instantly download any invoice as a lightweight `.txt` plain-text file or PDF.
*   **Refund & Return Management:** Allows authorized administrators to process full invoice refunds, automatically adjusting and restocking quantities into the inventory while recording detailed refund logs.

### 3. Comprehensive Inventory & Category Management
*   **Custom Dynamic Attributes:** Define custom specifications (e.g., color, size, weight, brand) globally per category, dynamically rendering corresponding fields when adding or updating products.
*   **Bulk Inventory Operations:** Built-in Excel import and export template handlers to add or update hundreds of products in seconds using PhpSpreadsheet.
*   **Safe-Delete Product Trash:** Deleted products are safely moved to a dedicated "Trash Bin" archive (`removed_products.php`) for up to 30 days before permanent deletion, enabling instant one-click restorations.

### 4. Finance, Debt & Zakat Operations
*   **Strict Cash-Basis Financial Accounting:** Powerful business-day cycles (shifts) tracked via a robust "Start Shift" and "End Shift" mechanism. Opening cash, sales revenue, refunds, drawer-drawn expenses, and closing balance audits are fully tracked.
*   **Customer Credit & Debt Ledger:** Manage customer credit limits with ease. Integrates a dedicated payments tracker for incremental debt recovery, which automatically allocates payments across older unpaid or partially paid invoices sequentially.
*   **Rental Management Module:** Automates shop rental payments with integrated reminders, landlord detail trackers, monthly payment receipts, and smart overdue warning flags.
*   **Dedicated Zakat Calculator:** An innovative, built-in Islamic financial calculator. It tracks current gold and silver market prices to dynamically compute Nisab thresholds and due Zakat (2.5%) based on net cash, trade goods, and personal assets minus liabilities.

### 5. Smart Notifications & System Health
*   **Adaptive Notification Panel:** Real-time system alerts notifying administrators of low stock thresholds, upcoming rental dues, automated system backups, and religious/national holidays.
*   **Technical System Monitor:** Beautiful dedicated diagnostics interface showing technical environment data, including PHP version, MySQL version, active extensions, memory limits, and file upload thresholds.
*   **Moroccan Holiday Synchronization:** Dynamic integration with astronomical and lunar APIs to automatically pull and sync Moroccan Islamic and national holidays.
*   **Automated Backups & Restore:** Automated database snapshot scheduler with zip compression and an intuitive interactive restoration progress bar.

---

## 🛠️ Technology Stack

*   **Backend Language:** PHP 7.4+ / PHP 8.x
*   **Database Engine:** MySQL 5.7+ / MariaDB 10.x (using `mysqli` extension)
*   **Frontend Technologies:** HTML5, CSS3, Tailwind CSS (via Tailwind CDN & custom classes), Vanilla JS
*   **Libraries & Plugins:**
    *   **ZXing (Zebra Crossing):** High-speed camera barcode decoding.
    *   **JsBarcode:** High-quality client-side barcode generation.
    *   **jsPDF & html2canvas:** Modern vector PDF generator.
    *   **PhpSpreadsheet:** High-performance Microsoft Excel reader and writer.
    *   **SweetAlert2:** Beautiful interactive alert dialogues and modals.

---

## 📦 File Structure

```text
├── lang/                       # Localization assets (Arabic and French dictionaries)
│   ├── ar.php                  # Primary Arabic translation dictionary
│   └── fr.php                  # Primary French translation dictionary
├── src/                        # System core modules and views
│   ├── img/                    # Static UI images and uploads folder
│   ├── support/                # Logos and support graphics
│   ├── AnnualAnalyzer.php      # Predictive annual sales analyzer module
│   ├── config_version.php      # Version controls and build numbers
│   ├── header.php              # UI Header module with navigation bar
│   ├── footer.php              # UI Footer module
│   ├── sidebar.php             # Primary sidebar navigation layout
│   ├── language.php            # Localization runtime router
│   ├── settings_sidebar.php    # Settings secondary navigation sidebar
│   └── input.css               # Base CSS stylesheet
├── api.php                     # Central JSON REST API Router
├── db.php                      # MySQL Database connection configuration
├── index.php                   # Authentication gate & redirect controller
├── login.php                   # Secure user login interface
├── logout.php                  # Session termination script
├── register.php                # Admin user registration gate
├── install.php                 # Interactive automatic installer & schema builder
├── pos.php                     # Core Interactive Point of Sale view
├── customers.php               # Customer relations manager & credit ledger
├── products.php                # Master Inventory & dynamic attribute panel
├── removed_products.php        # Product archive & safety trash bin
├── invoices.php                # Global invoice search & refund gateway
├── reports.php                 # Sales reports, chart analytics, and shifts panel
├── expenses.php                # Shop expense tracking and ledger
├── notifications.php           # Global notification viewer and logs
├── settings.php                # App branding, currency, tax, backups, and rent parameters
├── zakat_calculator.php        # Built-in financial Zakat calculator module
├── customer_display.php        # Secondary monitor live customer screen
└── test_data_full.php          # 30-day mock cycle & sales simulation generator
```

---

## 🚀 Installation & Setup

1.  **Clone the Repository:**
    ```bash
    git clone https://github.com/yourusername/smart-shop-pos.git
    cd smart-shop-pos
    ```

2.  **Configure Environment:**
    *   Open `db.php` and configure your database server details (Server name, Username, Password, Database Name).
    
3.  **Run Installer:**
    *   Navigate to your project root URL in your browser and append `/install.php` (e.g., `http://localhost/smart-shop-pos/install.php`).
    *   Follow the automated setup prompts. The installer will construct your tables, relationships, and set up your initial administrative credentials.

4.  **Seed Demo Data (Optional):**
    *   To quickly preview the application with realistic data, run `test_data_full.php` in your browser. This will populate the system with mock products, categories, active customers, and a full 30-day cycle of mock sales, refunds, expenses, and payments.

---

## 📜 License & Credits

*   **Developer:** Hamza Saadi - **EagleShadow Technology**
*   **Website:** [EagleShadow Technology](https://eagleshadow.technology)
*   **Support & Contact:** `support@eagleshadow.technology`
*   **License:** Under EagleShadow commercial and proprietary license parameters. Refer to `license.php` and `credits.php` for complete compliance details.

---
---

# نظام سمارت شوب لنقاط البيع وإدارة المتاجر (Smart Shop POS)

نظام محاسبي وإداري متكامل ومتقدم لإدارة نقاط البيع والمخازن، مصمم خصيصاً لتلبية احتياجات محلات التجزئة، السوبر ماركت، محلات الملابس، والمؤسسات الصغيرة والمتوسطة. يتميز النظام بواجهة مستخدم عصرية وسريعة جداً مبنية باستخدام Tailwind CSS ولغة جافا سكريبت البسيطة، مع معالجة خلفية متينة وقوية مدعومة بلغة PHP وقاعدة بيانات MySQL/MariaDB، مع دعم كامل للغتين العربية والفرنسية والاتجاه من اليمين إلى اليسار (RTL).

---

## 🌟 الميزات الأساسية للنظام

### 1. واجهة نقطة بيع (POS) متكاملة وذكية
*   **مسح الباركود الهجين:** دعم كامل للماسحات الضوئية اليدوية (USB أو Bluetooth بتخطيطات لوحة المفاتيح المختلفة مثل QWERTY و AZERTY) بالإضافة إلى ميزة القراءة التلقائية عبر كاميرا الهاتف الذكي أو الويب كام من خلال مكتبة ZXing المتقدمة.
*   **مؤشرات مخزون ذكية:** عرض تفاعلي وتصنيف للمنتجات مع إشارات تحذيرية ملونة لمستويات المخزون (اللون الأخضر للكميات الجيدة، الأصفر للمخزون المنخفض، والأحمر الوامض للكميات الحرجة).
*   **حساب تكاليف التوصيل الآلي:** نظام شحن ذكي يقوم بحساب رسوم التوصيل تلقائياً وفقاً للقرى والمدن المحددة (توصيل داخل المدينة أو خارجها).
*   **نظام خصومات مرن:** إمكانية تطبيق خصم فوري كنسبة مئوية أو قيمة مالية محددة مباشرة على سلة المشتريات مع تحديث فوري للمجاميع.
*   **شاشة عرض العملاء الثنائية:** شاشة مخصصة للزبائن (`customer_display.php`) تعمل على الشاشات الثانوية لعرض قائمة المشتريات، السعر الإجمالي، ومبلغ الصرف المتبقي بشكل فوري ومباشر.

### 2. الفوترة وإصدار الفواتير بتنسيقات متعددة
*   **فواتير A4 احترافية:** تصاميم فواتير حديثة وممتازة يتم تصديرها كملف PDF متناسق بميزات vector عبر مكتبة jsPDF.
*   **فواتير حرارية (80mm):** نموذج طباعة مخصص للطابعات الحرارية يحتوي على باركود الفاتورة الرقمي، تفاصيل المنتجات، الضرائب والرسوم، ومبلغ الصرف المرتجع، مع تذييل شكر مخصص.
*   **تنسيقات تصدير متعددة:** إمكانية تحميل أي فاتورة بنقرة زر كملف نصي خفيف `.txt` أو كملف PDF.
*   **بوابة المرتجعات والمستردات:** نظام إدارة شامل يسمح للمسؤولين بإجراء عمليات إرجاع كلي أو جزئي للفاتورة مع إعادة السلع المستردة تلقائياً إلى المخزن وتوثيق حركة الاسترداد بالتفصيل.

### 3. إدارة المخزون والمستودعات المتقدمة
*   **حقول مخصصة ديناميكية:** إمكانية تعيين مواصفات مخصصة لكل فئة منتجات (مثل: اللون، المقاس، الوزن، الماركة)، لتظهر هذه الحقول تلقائياً وبشكل ديناميكي عند إضافة أو تعديل منتج ينتمي لهذه الفئة.
*   **عمليات الاستيراد والتصدير الجماعية:** معالج متكامل لرفع مئات المنتجات وتحديثها دفعة واحدة باستخدام ملفات Excel عبر PhpSpreadsheet.
*   **سلة المحذوفات الآمنة:** عند حذف أي منتج، يتم نقله تلقائياً إلى أرشيف سلة المحذوفات الآمنة (`removed_products.php`) والاحتفاظ به لمدة 30 يوماً مع إمكانية استعادته بضغطة زر واحدة قبل الحذف النهائي.

### 4. العمليات المالية والديون وحساب الزكاة
*   **محاسبة يومية دقيقة وصارمة:** نظام فترات عمل يومية (شفتات) يوثق بدء اليوم المالي، رصيد الصندوق الافتتاحي، المبيعات النقدية، المبيعات الآجلة، الديون المستردة، المصاريف المسحوبة من الدرج، والتقفيل النهائي للصندوق.
*   **دفتر الديون والمبيعات الآجلة:** تتبع حسابات العملاء ومبالغ الديون بدقة، مع نظام تخصيص دفعات السداد وتوزيعها تلقائياً على الفواتير غير المدفوعة أو المدفوعة جزئياً بالترتيب الزمني.
*   **إدارة إيجارات المحل:** نظام تذكير ذكي لمستحقات إيجار المحل، تدوين بيانات المالك، إصدار سندات سداد شهرية، وإشعارات تحذيرية عند تأخر الدفع.
*   **حاسبة الزكاة الشرعية:** نظام رائد ومدمج لحساب الزكاة الشرعية وفق المقاييس الشرعية. يتيح إدخال أسعار الذهب والفضة الحالية لحساب حد النصاب تلقائياً ومقدار الزكاة الواجبة (2.5%) بناءً على السيولة النقدية، البضائع التجارية، الأصول المالية والخصومات والالتزامات.

### 5. نظام التنبيهات الذكي وصيانة النظام
*   **لوحة الإشعارات الفورية:** لوحة إشعارات مخصصة لتنبيه المسؤولين بالمنتجات منتهية الصلاحية، مستحقات الإيجار، تذكيرات النسخ الاحتياطي، وحالة العطلات الوطنية والدينية القادمة.
*   **مراقب صحة النظام الفني:** واجهة فنية متكاملة تعرض معلومات السيرفر مثل إصدار PHP، إصدار MySQL، الإضافات النشطة، والحد الأقصى لحجم الملفات المرفوعة.
*   **مزامنة العطلات الرسمية والدينية:** مزامنة ذكية وتلقائية عبر واجهات برمجية فلكية (APIs) لجلب وتحديث العطلات الرسمية والدينية في المملكة المغربية.
*   **النسخ الاحتياطي والاستعادة الذكية:** نظام جدولة النسخ الاحتياطي الدوري لقاعدة البيانات، مع شريط تقدم تفاعلي متقدم يوضح النسبة المئوية لعملية استرجاع البيانات بدقة وسلاسة.

---

## 🛠️ التقنيات المستخدمة

*   **لغة البرمجة الخلفية (Backend):** PHP 7.4+ / PHP 8.x
*   **قاعدة البيانات:** MySQL 5.7+ / MariaDB 10.x (باستخدام مكتبة `mysqli`)
*   **تقنيات الواجهة الأمامية:** HTML5, CSS3, Tailwind CSS, Vanilla JS
*   **المكتبات والإضافات:**
    *   **ZXing (Zebra Crossing):** لمعالجة وقراءة الباركود عبر الكاميرا.
    *   **JsBarcode:** لتوليد الأكواد الرقمية (الباركود) للفواتير والمنتجات.
    *   **jsPDF & html2canvas:** لتحويل وتصدير الفواتير كملفات PDF عالية الدقة.
    *   **PhpSpreadsheet:** لقراءة وكتابة ملفات Microsoft Excel بكفاءة.
    *   **SweetAlert2:** لإظهار النوافذ المنبثقة التفاعلية ورسائل التنبيه الجذابة.

---

## 📦 هيكلة الملفات البرمجية

```text
├── lang/                       # ملفات الترجمة (العربية والفرنسية)
│   ├── ar.php                  # ملف تعريب النظام بالكامل
│   └── fr.php                  # ملف الترجمة الفرنسية
├── src/                        # المكونات والوحدات الأساسية
│   ├── img/                    # الصور الثابتة ومجلد المرفقات المرفوعة
│   ├── support/                # شعارات الدعم والمطور
│   ├── AnnualAnalyzer.php      # محلل المبيعات السنوي التنبؤي
│   ├── config_version.php      # أرقام إصدارات النظام وبناء النظام
│   ├── header.php              # الجزء العلوي للواجهة (Header) وشريط التنقل
│   ├── footer.php              # تذييل الصفحات والمؤثرات
│   ├── sidebar.php             # شريط التنقل الجانبي الرئيسي
│   ├── language.php            # موجه اللغات التلقائي في النظام
│   ├── settings_sidebar.php    # القائمة الجانبية الفرعية للإعدادات
│   └── input.css               # ملف التنسيق الأساسي للأنماط
├── api.php                     # موجه ومستقبل طلبات JSON المركزي (REST API)
├── db.php                      # إعدادات الاتصال بقاعدة بيانات MySQL
├── index.php                   # صفحة فحص الجلسة وبوابة توجيه الدخول
├── login.php                   # واجهة تسجيل دخول المستخدمين المؤمنة
├── logout.php                  # ملف إنهاء الجلسة والخروج من النظام
├── register.php                # واجهة تسجيل مدراء النظام
├── install.php                 # برنامج التثبيت التلقائي وبناء الجداول للمرة الأولى
├── pos.php                     # واجهة نقطة البيع التفاعلية الأساسية
├── customers.php               # لوحة تتبع العملاء، حساباتهم، وسجل الديون
├── products.php                # إدارة المنتجات، المستودعات، والخصائص الديناميكية
├── removed_products.php        # أرشيف المحذوفات المؤقت والمنتجات المنسقة
├── invoices.php                # محرك البحث عن الفواتير وبوابة معالجة المرتجعات
├── reports.php                 # تقارير المبيعات، الرسوم البيانية، وتقفيل الشفتات
├── expenses.php                # لوحة تسجيل المصاريف والمدفوعات العامة
├── notifications.php           # مستعرض الإشعارات والتحذيرات وتفاصيلها
├── settings.php                # إعدادات المتجر، الضرائب، العملة، النسخ الاحتياطي، والإيجارات
├── zakat_calculator.php        # حاسبة زكاة المال، الذهب، عروض التجارة، والديون
├── customer_display.php        # شاشة العميل اللحظية المخصصة للشاشة الثانية
└── test_data_full.php          # مولد البيانات التجريبية ومحاكي دورة مبيعات 30 يوماً
```

---

## 🚀 طريقة التثبيت والتشغيل

1.  **تحميل المشروع:**
    ```bash
    git clone https://github.com/yourusername/smart-shop-pos.git
    cd smart-shop-pos
    ```

2.  **إعداد قاعدة البيانات:**
    *   قم بفتح ملف `db.php` واكتب بيانات الاتصال بقاعدة البيانات الخاصة بك (اسم السيرفر، اسم المستخدم، كلمة المرور، واسم قاعدة البيانات).
    
3.  **بدء معالج التثبيت التلقائي:**
    *   افتح متصفح الويب واكتب رابط المجلد مضافاً إليه `/install.php` (على سبيل المثال: `http://localhost/smart-shop-pos/install.php`).
    *   اتبع الخطوات الإرشادية لإنشاء الجداول والروابط تلقائياً وإنشاء حساب المدير الأول للنظام.

4.  **توليد بيانات تجريبية (اختياري):**
    *   لتجربة النظام فوراً ورؤية الإحصائيات، قم بطلب ملف `test_data_full.php` في المتصفح. سيقوم هذا الملف بإنشاء أقسام ومنتجات وتوليد محاكاة كاملة لمبيعات ومصاريف ومرتجع يومي على مدار 30 يوماً سابقة لرؤية الرسوم البيانية والتحليلات بشكل رائع ومثالي.

---

## 📜 حقوق الملكية والدعم

*   **المطور والمهندس:** حمزة سعدي - **EagleShadow Technology**
*   **الموقع الإلكتروني:** [مؤسسة إيجل شادو للتكنولوجيا](https://eagleshadow.technology)
*   **البريد الإلكتروني للدعم الفني:** `support@eagleshadow.technology`
*   **الترخيص:** جميع حقوق هذا النظام محفوظة لمؤسسة إيجل شادو بموجب تراخيص الملكية الفكرية التجارية للمؤسسة. يرجى مراجعة ملفات `license.php` و `credits.php` للاطلاع على كامل بنود الاستخدام والتفاصيل.
