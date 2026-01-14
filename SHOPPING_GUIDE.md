# How to Shop on VanityDZ

## Step 1: Browse Products
- Open `index.html` in your browser
- View the product catalog with images, names, categories, and prices
- Each product has an "Add to Cart" button

## Step 2: Add Products to Cart
- Click the **"Add to Cart"** button on any product
- The cart count in the header will update
- You can add multiple products

## Step 3: View Cart
- Click **"Cart"** in the navigation menu
- Open `cart.html` to see your cart items
- Each item shows:
  - Product image and name
  - Price and quantity controls
  - Subtotal calculation
  - Remove button

## Step 4: Manage Cart
- **Change Quantity**: Use + and - buttons or type in the quantity box
- **Remove Items**: Click the red "Remove" button
- **View Total**: See the total price at the bottom

## Step 5: Checkout
- Click **"Proceed to Checkout"** button
- Open `checkout.html`
- Fill in your information:
  - Full Name
  - Phone Number
  - Address
- Review the total price
- Click **"Place Order"** to complete purchase

## For Dynamic Version (PHP):
1. Set up XAMPP as described in setup instructions
2. Visit `http://localhost/vanitydz/`
3. The cart will actually save items and process orders
4. Admin can add real products via `admin/index.php`

## Note:
The static HTML version shows the interface but doesn't save data. For full functionality, use the PHP version with database.