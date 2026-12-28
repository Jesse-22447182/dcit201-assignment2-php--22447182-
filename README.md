
Name: Jesse Dylan Baffour Kyei \
ID: 22447182\
Repository: https://github.com/Jesse-22447182/dcit201-assignment2-php--22447182-.git\
\
## Question 1: Encapsulation (`StudentRecord`)\
- **`private` vs. `readonly`**: `private` restricts visibility to inside the declaring class; `readonly` allows a typed property to be initialized only once (cannot be reassigned afterward).\
- **Why `$studentId` is `public readonly`**: Callers can read the ID directly without boilerplate getters while preventing accidental or external reassignment.\
- **Why `$scores` is `private`**: Scores must pass validation in `addScore()` (format `AAAA 999`, `0\'96100`, no duplicates) so averages and grades stay valid.\
\
## Question 2: Inheritance (`Product`, `FoodItem`, `ElectronicItem`, `SmartPhone`)\
- **Why `SmartPhone` can use `$this->name` but not `$this->sku`**: `$name` is `protected` (accessible to subclasses), whereas `$sku` is `private` to `Product` and must be accessed through `getSku()`.\
- **Overriding `getSku()` in `FoodItem`**: Produces a fatal error (`Cannot override final method Product::getSku()`) because `getSku()` is marked `final` to keep SKU retrieval consistent across all products.\
\
## Question 3: Polymorphism (`PaymentMethod` & `checkout()`)\
- **How `checkout()` varies behavior without changing**: It type-hints `PaymentMethod`, so PHP dispatches `getName()` and `getFee()` dynamically to each concrete class without `if`, `switch`, or `instanceof`.\
- **Adding a Gift Voucher**: Add a `GiftVoucher` class implementing `PaymentMethod`; no changes are needed in `PaymentMethod`, `checkout()`, or existing payment classes.\
\
## Question 4: Abstraction (`Exportable`, `ReportExporter`, `Timestampable`)\
- **Why `export()` is `final` while `formatHeader()` and `formatRow()` are `abstract`**: `export()` locks down the shared template workflow, while the format hooks force subclasses to implement CSV- vs. Markdown-specific output.\
- **Roles**:\
  - `Exportable` (interface): public contract for exporters and `saveReport()`.\
  - `ReportExporter` (abstract class): shared state (`$title`, `$date`), template method, and abstract hooks; cannot be instantiated directly.\
  - `Timestampable` (trait): reusable `stamp()` helper mixed into `ReportExporter`.\
```[cite: 1, 3, 4, 5]}


AI was used in setting up the temnplayte for the Readme.md file 
