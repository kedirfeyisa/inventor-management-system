# User Guide - Inventory Management System

## Getting Started

After installation, you'll have access to a complete inventory management system with an intuitive interface.

## Navigation

The system uses a **sidebar navigation** on the left side with the following sections:

1. **Dashboard** - Overview and statistics
2. **Products** - Manage inventory items
3. **Categories** - Organize products
4. **Suppliers** - Manage supplier contacts
5. **Stock Movements** - Track inventory changes

## Module Guides

### 1. Dashboard

**Purpose**: Get a quick overview of your inventory status

**What You'll See**:
- **Total Products Card** (Purple gradient) - Shows total number of products
- **Categories Card** (Pink gradient) - Shows total number of categories
- **Low Stock Card** (Orange gradient) - Shows products below minimum stock
- **Recent Stock Movements Table** - Last 5 stock transactions

**Actions**: None - This is a read-only overview page

---

### 2. Products Module

**Purpose**: Manage all your inventory items

#### Viewing Products (Products Index)

**What You'll See**:
- Table with columns: SKU, Name, Category, Price, Quantity, Status, Actions
- Status badges: "Low Stock" (red) or "In Stock" (green)
- Action buttons: Edit (yellow) and Delete (red)

**Actions**:
- Click **"Add Product"** button (top right) to create new product
- Click **Edit icon** to modify product details
- Click **Delete icon** to remove product (with confirmation)

#### Adding a Product

**Form Fields**:
1. **Product Name** (required) - e.g., "Laptop Dell XPS 15"
2. **SKU** (required, unique) - e.g., "ELEC-001"
3. **Description** (optional) - Product details
4. **Category** (required) - Select from dropdown
5. **Price** (required) - e.g., 1299.99
6. **Quantity** (required) - Current stock level
7. **Minimum Stock Level** (required) - Alert threshold

**Buttons**:
- **Save Product** - Creates the product
- **Cancel** - Returns to product list

#### Editing a Product

Same form as adding, but pre-filled with existing data. Update any field and click "Update Product".

**Tips**:
- SKU must be unique across all products
- Set minimum stock level to trigger low stock alerts
- Price accepts decimal values (e.g., 29.99)

---

### 3. Categories Module

**Purpose**: Organize products into logical groups

#### Viewing Categories

**What You'll See**:
- Table with columns: Name, Description, Products Count, Actions
- Product count badge shows how many products in each category
- Action buttons: Edit and Delete

**Actions**:
- Click **"Add Category"** to create new category
- Click **Edit icon** to modify category
- Click **Delete icon** to remove (will also delete associated products!)

#### Adding a Category

**Form Fields**:
1. **Category Name** (required) - e.g., "Electronics"
2. **Description** (optional) - Category details

**Example Categories**:
- Electronics
- Furniture
- Stationery
- Clothing
- Food & Beverages
- Office Supplies

---

### 4. Suppliers Module

**Purpose**: Maintain supplier contact information

#### Viewing Suppliers

**What You'll See**:
- Table with columns: Name, Email, Phone, Address, Actions
- Action buttons: Edit and Delete

**Actions**:
- Click **"Add Supplier"** to create new supplier
- Click **Edit icon** to modify supplier details
- Click **Delete icon** to remove supplier

#### Adding a Supplier

**Form Fields**:
1. **Supplier Name** (required) - e.g., "Tech Supplies Co."
2. **Email** (required, unique) - e.g., "contact@techsupplies.com"
3. **Phone** (required) - e.g., "+1-555-0101"
4. **Address** (optional) - Physical address

**Tips**:
- Email must be unique for each supplier
- Phone can be in any format
- Address is optional but recommended

---

### 5. Stock Movements Module

**Purpose**: Track all inventory changes (receiving and sales)

#### Viewing Stock Movements

**What You'll See**:
- Table with columns: Product, Type, Quantity, Notes, Date
- Type badges: "IN" (green) or "OUT" (red)
- Pagination controls at bottom
- Most recent movements appear first

**Actions**:
- Click **"Record Movement"** to add new stock transaction

#### Recording a Stock Movement

**Form Fields**:
1. **Product** (required) - Select from dropdown (shows current stock)
2. **Movement Type** (required) - Choose "Stock In" or "Stock Out"
3. **Quantity** (required) - Number of units
4. **Notes** (optional) - Transaction details

**Movement Types**:

**Stock IN** (Receiving Inventory):
- Use when receiving new stock from suppliers
- Use when returning items to inventory
- Adds to product quantity

**Stock OUT** (Sales/Usage):
- Use when selling products
- Use when removing damaged items
- Subtracts from product quantity
- System prevents negative stock

**Example Scenarios**:

1. **Receiving Shipment**:
   - Product: Laptop Dell XPS 15
   - Type: Stock In
   - Quantity: 50
   - Notes: "Shipment from Tech Supplies Co."

2. **Making a Sale**:
   - Product: Wireless Mouse
   - Type: Stock Out
   - Quantity: 5
   - Notes: "Sold to ABC Company"

3. **Damaged Goods**:
   - Product: Office Desk
   - Type: Stock Out
   - Quantity: 2
   - Notes: "Damaged during transport"

---

## Common Workflows

### Workflow 1: Setting Up Your Inventory

1. **Create Categories**
   - Go to Categories → Add Category
   - Create categories like "Electronics", "Furniture", etc.

2. **Add Suppliers**
   - Go to Suppliers → Add Supplier
   - Enter supplier contact information

3. **Add Products**
   - Go to Products → Add Product
   - Fill in product details
   - Assign to appropriate category
   - Set initial quantity and minimum stock level

4. **Record Initial Stock**
   - Go to Stock Movements → Record Movement
   - Select product
   - Choose "Stock In"
   - Enter initial quantity
   - Notes: "Initial inventory"

### Workflow 2: Receiving New Stock

1. Go to **Stock Movements** → **Record Movement**
2. Select the product
3. Choose **"Stock In"**
4. Enter quantity received
5. Add notes (e.g., "PO #12345 from Supplier X")
6. Click **"Record Movement"**
7. Product quantity automatically increases

### Workflow 3: Processing a Sale

1. Go to **Stock Movements** → **Record Movement**
2. Select the product
3. Choose **"Stock Out"**
4. Enter quantity sold
5. Add notes (e.g., "Invoice #67890 to Customer Y")
6. Click **"Record Movement"**
7. Product quantity automatically decreases

### Workflow 4: Monitoring Low Stock

1. Check **Dashboard** for low stock count
2. Go to **Products** page
3. Look for red "Low Stock" badges
4. Products with quantity ≤ minimum stock level are flagged
5. Order more stock from suppliers
6. Record receipt as "Stock In"

### Workflow 5: Updating Product Information

1. Go to **Products**
2. Find the product to update
3. Click **Edit icon** (yellow button)
4. Modify any fields (name, price, minimum stock, etc.)
5. Click **"Update Product"**
6. Success message confirms update

---

## Tips & Best Practices

### Product Management
- Use consistent SKU format (e.g., CAT-001, CAT-002)
- Set realistic minimum stock levels
- Update prices regularly
- Add detailed descriptions for clarity

### Category Organization
- Keep categories broad but meaningful
- Don't create too many categories
- Use descriptions to clarify category purpose

### Stock Movements
- Always add notes for tracking
- Record movements immediately
- Review movement history regularly
- Use consistent note format

### Supplier Management
- Keep contact information up to date
- Add multiple contacts if available
- Include full address for shipping

### Inventory Monitoring
- Check dashboard daily
- Act on low stock alerts promptly
- Review stock movements weekly
- Audit inventory monthly

---

## Understanding the Interface

### Color Coding

**Badges**:
- **Blue** - Category tags
- **Green** - Stock In, In Stock status
- **Red** - Stock Out, Low Stock alerts
- **Primary** - Product counts

**Buttons**:
- **Blue (Primary)** - Main actions (Add, Save)
- **Yellow (Warning)** - Edit actions
- **Red (Danger)** - Delete actions
- **Gray (Secondary)** - Cancel actions

### Icons

- **📊 Speedometer** - Dashboard
- **📦 Box** - Products
- **🏷️ Tags** - Categories
- **🚚 Truck** - Suppliers
- **↔️ Arrows** - Stock Movements
- **➕ Plus Circle** - Add new item
- **✏️ Pencil** - Edit item
- **🗑️ Trash** - Delete item

### Alerts

**Success (Green)**:
- "Product created successfully"
- "Category updated successfully"
- Auto-dismisses after 5 seconds

**Error (Red)**:
- "Insufficient stock"
- "Validation errors"
- Stays until dismissed

---

## Keyboard Shortcuts

- **Tab** - Navigate between form fields
- **Enter** - Submit forms
- **Esc** - Close modals/alerts (if implemented)

---

## Mobile Usage

The system is fully responsive:
- Sidebar collapses on mobile
- Tables scroll horizontally
- Forms stack vertically
- Touch-friendly buttons

---

## Data Validation

The system validates:
- Required fields must be filled
- SKU must be unique
- Email must be valid format
- Prices must be positive numbers
- Quantities must be integers
- Stock Out cannot exceed available quantity

---

## Reporting

### Available Reports

1. **Dashboard Statistics**
   - Total products
   - Total categories
   - Low stock count

2. **Stock Movement History**
   - Complete audit trail
   - Filterable by date
   - Paginated results

### Future Reporting (Not Yet Implemented)
- Inventory valuation
- Sales reports
- Supplier performance
- Stock turnover rate

---

## Frequently Asked Questions

**Q: Can I delete a category with products?**
A: Yes, but it will also delete all products in that category. Be careful!

**Q: What happens if I try to sell more than available stock?**
A: The system will show an error: "Insufficient stock" and prevent the transaction.

**Q: Can I edit stock quantity directly?**
A: No, use Stock Movements to maintain accurate history. This creates an audit trail.

**Q: How do I know which products need reordering?**
A: Check the Dashboard for low stock count, or look for red "Low Stock" badges on the Products page.

**Q: Can I undo a stock movement?**
A: Not directly. Record a reverse movement (e.g., if you recorded Stock Out by mistake, record Stock In with same quantity).

**Q: Is there a limit to how many products I can add?**
A: No hard limit, but performance may vary with very large inventories (10,000+ products).

**Q: Can multiple users access the system?**
A: Currently, no user authentication is implemented. This is a single-user system.

---

## Getting Help

If you encounter issues:

1. Check the **SETUP_GUIDE.md** for installation problems
2. Review **README.md** for technical details
3. Check **FEATURES.md** for feature explanations
4. Refer to **PROJECT_STRUCTURE.md** for code organization

---

## System Requirements

- Modern web browser (Chrome, Firefox, Safari, Edge)
- JavaScript enabled
- Minimum screen resolution: 1024x768
- Internet connection (for Bootstrap CDN)

---

Enjoy managing your inventory efficiently! 🎉
