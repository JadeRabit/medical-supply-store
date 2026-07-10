## 1. Backend - fetch random reviews for landing page

- [x] 1.1 Add random reviews query to `routes/index.js` GET / route - join reviews with users and products, `ORDER BY RAND() LIMIT 4`
- [x] 1.2 Pass `landingReviews` data to `res.render('index', ...)` in the home route

## 2. Landing page - wishlist buttons on product cards

- [x] 2.1 Add wishlist heart button to featured product cards (inside the card div, near the Add to Cart button) in `views/index.ejs`
- [x] 2.2 Add wishlist heart button to new arrivals product cards in `views/index.ejs`
- [x] 2.3 Ensure the wishlist button uses the existing `toggleWishlist()` function and is conditionally shown/handled for logged-out users

## 3. Landing page - random reviews section

- [x] 3.1 Add "What Our Customers Say" section to `views/index.ejs` that displays `landingReviews` with reviewer name, star rating, comment, and product name
- [x] 3.2 Conditionally hide the section when no reviews exist

## 4. Verify

- [x] 4.1 Start the server and confirm wishlist buttons appear on landing page product cards
- [x] 4.2 Confirm logged-in users can toggle wishlist state from landing page
- [x] 4.3 Confirm random reviews section displays on landing page
- [x] 4.4 Confirm section hides when no reviews exist
