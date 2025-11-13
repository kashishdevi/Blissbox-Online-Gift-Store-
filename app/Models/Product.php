<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'description', 'price', 'image', 'category', 'seller', 
        'featured', 'popular', 'stock', 'occasion'
    ];

    /**
     * Get featured products
     */
    public static function getFeaturedProducts()
    {
        return self::getAllProducts()->where('featured', true)->take(8);
    }

    /**
     * Get popular products
     */
    public static function getPopularProducts()
    {
        return self::getAllProducts()->where('popular', true)->take(8);
    }

    /**
     * Get all products (static data - replace with database later)
     */
    public static function getAllProducts()
    {
        return collect([
            // For Him Products (8 products)
            [
                'id' => 1,
                'name' => 'Premium Leather Wallet',
                'price' => 2499.00,
                'image' => 'https://images.unsplash.com/photo-1627123424574-724758594e93?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
                'category' => 'For Him',
                'seller' => 'BlissBox',
                'featured' => true,
                'popular' => true,
                'description' => 'Genuine leather wallet with 8 card slots, ID window, and secure cash compartment. Perfect for everyday use.'
            ],
            [
                'id' => 2,
                'name' => 'Men\'s Luxury Watch',
                'price' => 18999.00,
                'image' => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
                'category' => 'For Him',
                'seller' => 'BlissBox',
                'featured' => true,
                'popular' => true,
                'description' => 'Elegant stainless steel chronograph watch with water resistance and date display. Classic design for formal occasions.'
            ],
            [
                'id' => 3,
                'name' => 'Wireless Bluetooth Headphones',
                'price' => 5999.00,
                'image' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
                'category' => 'For Him',
                'seller' => 'BlissBox',
                'featured' => true,
                'popular' => false,
                'description' => 'Active noise cancelling wireless headphones with 30-hour battery life and premium sound quality.'
            ],
            [
                'id' => 4,
                'name' => 'Men\'s Grooming Kit',
                'price' => 3499.00,
                'image' => 'https://images.unsplash.com/photo-1549465220-1a8b9238cd48?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=500&q=80',
                'category' => 'For Him',
                'seller' => 'BlissBox',
                'featured' => false,
                'popular' => true,
                'description' => 'Complete grooming set including trimmer, shaver, nose trimmer, and grooming accessories in a travel case.'
            ],
            [
                'id' => 5,
                'name' => 'Designer Sunglasses',
                'price' => 4299.00,
                'image' => 'https://images.unsplash.com/photo-1572635196237-14b3f281503f?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
                'category' => 'For Him',
                'seller' => 'BlissBox',
                'featured' => true,
                'popular' => false,
                'description' => 'Polarized UV protection sunglasses with durable frame and anti-glare coating for optimal eye protection.'
            ],
            [
                'id' => 6,
                'name' => 'Fitness Smartwatch',
                'price' => 8999.00,
                'image' => 'https://images.unsplash.com/photo-1544117519-31a4b719223d?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
                'category' => 'For Him',
                'seller' => 'BlissBox',
                'featured' => false,
                'popular' => true,
                'description' => 'Advanced fitness tracker with heart rate monitor, GPS tracking, sleep analysis, and 7-day battery life.'
            ],
            [
                'id' => 7,
                'name' => 'Men\'s Perfume Set',
                'price' => 2799.00,
                'image' => 'https://images.unsplash.com/photo-1541643600914-78b084683601?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
                'category' => 'For Him',
                'seller' => 'BlissBox',
                'featured' => true,
                'popular' => false,
                'description' => 'Premium fragrance collection featuring 3 distinct scents: woody, fresh, and oriental for different occasions.'
            ],
            [
                'id' => 8,
                'name' => 'Professional Briefcase',
                'price' => 6599.00,
                'image' => 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
                'category' => 'For Him',
                'seller' => 'BlissBox',
                'featured' => false,
                'popular' => true,
                'description' => 'Genuine leather laptop briefcase with padded compartment, multiple organizers, and secure combination locks.'
            ],

            // For Her Products (8 products)
            [
                'id' => 9,
                'name' => 'Rose Gold Jewelry Set',
                'price' => 8999.00,
                'image' => 'https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
                'category' => 'For Her',
                'seller' => 'BlissBox',
                'featured' => true,
                'popular' => true,
                'description' => 'Elegant rose gold plated necklace and matching earrings set with genuine crystal accents.'
            ],
            [
                'id' => 10,
                'name' => 'Designer Handbag',
                'price' => 12999.00,
                'image' => 'https://images.unsplash.com/photo-1584917865442-de89df76afd3?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
                'category' => 'For Her',
                'seller' => 'BlissBox',
                'featured' => true,
                'popular' => true,
                'description' => 'Luxury genuine leather handbag with gold-tone hardware, adjustable strap, and multiple secure compartments.'
            ],
            [
                'id' => 11,
                'name' => 'Women\'s Perfume Collection',
                'price' => 4599.00,
                'image' => 'https://images.unsplash.com/photo-1549465220-1a8b9238cd48?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
                'category' => 'For Her',
                'seller' => 'BlissBox',
                'featured' => true,
                'popular' => false,
                'description' => 'Premium fragrance set with 4 different floral scents including rose, jasmine, lily, and orchid notes.'
            ],
            [
                'id' => 12,
                'name' => 'Silk Scarf Collection',
                'price' => 3299.00,
                'image' => 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
                'category' => 'For Her',
                'seller' => 'BlissBox',
                'featured' => false,
                'popular' => true,
                'description' => 'Set of 3 premium 100% silk scarves in different patterns and colors for versatile styling options.'
            ],
            [
                'id' => 13,
                'name' => 'Women\'s Smart Watch',
                'price' => 7999.00,
                'image' => 'https://images.unsplash.com/photo-1434056886845-dac89ffe9b56?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
                'category' => 'For Her',
                'seller' => 'BlissBox',
                'featured' => true,
                'popular' => false,
                'description' => 'Elegant smartwatch with fitness tracking, heart rate monitor, notification alerts, and interchangeable bands.'
            ],
            [
                'id' => 14,
                'name' => 'Luxury Makeup Kit',
                'price' => 5699.00,
                'image' => 'https://images.unsplash.com/photo-1596462502278-27bfdc403348?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
                'category' => 'For Her',
                'seller' => 'BlissBox',
                'featured' => false,
                'popular' => true,
                'description' => 'Complete makeup collection including foundation, eyeshadow palette, lipsticks, brushes, and mirror.'
            ],
            [
                'id' => 15,
                'name' => 'Pearl Earrings',
                'price' => 6899.00,
                'image' => 'https://images.unsplash.com/photo-1535632066927-ab7c9ab60908?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
                'category' => 'For Her',
                'seller' => 'BlissBox',
                'featured' => true,
                'popular' => false,
                'description' => 'Elegant freshwater pearl earrings with sterling silver setting and secure clasp for special occasions.'
            ],
            [
                'id' => 16,
                'name' => 'Designer Sunglasses',
                'price' => 4899.00,
                'image' => 'https://images.unsplash.com/photo-1577803645773-f96470509666?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
                'category' => 'For Her',
                'seller' => 'BlissBox',
                'featured' => false,
                'popular' => true,
                'description' => 'Fashionable UV protection sunglasses with polarized lenses and stylish acetate frame design.'
            ],

            // Birthday Products (8 products)
            [
                'id' => 17,
                'name' => 'Birthday Cake Hamper',
                'price' => 1999.00,
                'image' => 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
                'category' => 'Birthday',
                'seller' => 'BlissBox',
                'featured' => true,
                'popular' => true,
                'description' => 'Delicious custom birthday cake with decorative candles, topper, and personalized message option.'
            ],
            [
                'id' => 18,
                'name' => 'Personalized Birthday Card',
                'price' => 499.00,
                'image' => 'https://images.unsplash.com/photo-1513475382585-d06e58bcb0e0?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
                'category' => 'Birthday',
                'seller' => 'BlissBox',
                'featured' => true,
                'popular' => true,
                'description' => 'Custom birthday card with personal message, name, and decorative elements. Available in various designs.'
            ],
            [
                'id' => 19,
                'name' => 'Birthday Balloon Set',
                'price' => 899.00,
                'image' => 'https://images.unsplash.com/photo-1530103862676-de8c9debad1d?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
                'category' => 'Birthday',
                'seller' => 'BlissBox',
                'featured' => true,
                'popular' => false,
                'description' => 'Colorful birthday balloon set including number balloons, latex balloons, and helium tank for easy setup.'
            ],
            [
                'id' => 20,
                'name' => 'Birthday Gift Hamper',
                'price' => 3499.00,
                'image' => 'https://images.unsplash.com/photo-1549465220-1a8b9238cd48?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
                'category' => 'Birthday',
                'seller' => 'BlissBox',
                'featured' => false,
                'popular' => true,
                'description' => 'Curated gift hamper including premium chocolates, cookies, tea, and decorative items beautifully packaged.'
            ],
            [
                'id' => 21,
                'name' => 'Birthday Decorations Kit',
                'price' => 1299.00,
                'image' => 'https://images.unsplash.com/photo-1530103862676-de8c9debad1d?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
                'category' => 'Birthday',
                'seller' => 'BlissBox',
                'featured' => true,
                'popular' => false,
                'description' => 'Complete birthday party decoration set including banners, streamers, centerpieces, and table decorations.'
            ],
            [
                'id' => 22,
                'name' => 'Personalized Birthday Cake',
                'price' => 2299.00,
                'image' => 'https://images.unsplash.com/photo-1464349095431-e9a21285b5f3?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
                'category' => 'Birthday',
                'seller' => 'BlissBox',
                'featured' => false,
                'popular' => true,
                'description' => 'Custom designed birthday cake with name, age, and theme-based decorations. Multiple flavor options available.'
            ],
            [
                'id' => 23,
                'name' => 'Birthday Photo Frame',
                'price' => 799.00,
                'image' => 'https://images.unsplash.com/photo-1513475382585-d06e58bcb0e0?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
                'category' => 'Birthday',
                'seller' => 'BlissBox',
                'featured' => true,
                'popular' => false,
                'description' => 'Personalized photo frame with birthday theme, name engraving option, and space for memorable photographs.'
            ],
            [
                'id' => 24,
                'name' => 'Birthday Champagne Set',
                'price' => 4599.00,
                'image' => 'https://images.unsplash.com/photo-1508258534926-b6d686f4bd0a?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
                'category' => 'Birthday',
                'seller' => 'BlissBox',
                'featured' => false,
                'popular' => true,
                'description' => 'Premium champagne bottle with two elegant flutes, decorative ribbon, and personalized tag for celebrations.'
            ],

            // Anniversary Products (8 products)
            [
                'id' => 25,
                'name' => 'Romantic Dinner Set',
                'price' => 8999.00,
                'image' => 'https://images.unsplash.com/photo-1414235077428-338989a2e8c0?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
                'category' => 'Anniversary',
                'seller' => 'BlissBox',
                'featured' => true,
                'popular' => true,
                'description' => 'Complete romantic dinner setup including tableware, candles, rose petals, and gourmet dinner for two.'
            ],
            [
                'id' => 26,
                'name' => 'Love Photo Album',
                'price' => 2399.00,
                'image' => 'https://images.unsplash.com/photo-1513475382585-d06e58bcb0e0?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
                'category' => 'Anniversary',
                'seller' => 'BlissBox',
                'featured' => true,
                'popular' => true,
                'description' => 'Personalized leather-bound photo album with custom cover text and pages for cherished memories.'
            ],
            [
                'id' => 27,
                'name' => 'Anniversary Jewelry Set',
                'price' => 15999.00,
                'image' => 'https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
                'category' => 'Anniversary',
                'seller' => 'BlissBox',
                'featured' => true,
                'popular' => false,
                'description' => 'Diamond anniversary jewelry collection including necklace and earrings set in premium sterling silver.'
            ],
            [
                'id' => 28,
                'name' => 'Romantic Getaway Package',
                'price' => 25999.00,
                'image' => 'https://images.unsplash.com/photo-1566073771259-6a8506099945?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
                'category' => 'Anniversary',
                'seller' => 'BlissBox',
                'featured' => false,
                'popular' => true,
                'description' => 'All-inclusive romantic weekend getaway package with accommodation, dining, and special experiences.'
            ],
            [
                'id' => 29,
                'name' => 'Personalized Love Story Book',
                'price' => 3299.00,
                'image' => 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
                'category' => 'Anniversary',
                'seller' => 'BlissBox',
                'featured' => true,
                'popular' => false,
                'description' => 'Custom hardcover book telling your unique love story with photos and personalized text throughout.'
            ],
            [
                'id' => 30,
                'name' => 'Anniversary Wine Set',
                'price' => 6899.00,
                'image' => 'https://images.unsplash.com/photo-1508258534926-b6d686f4bd0a?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
                'category' => 'Anniversary',
                'seller' => 'BlissBox',
                'featured' => false,
                'popular' => true,
                'description' => 'Premium wine selection including two vintage bottles with custom labels and crystal wine glasses.'
            ],
            [
                'id' => 31,
                'name' => 'Romantic Rose Petal Set',
                'price' => 1899.00,
                'image' => 'https://images.unsplash.com/photo-1519378058457-4c29a0a2efac?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
                'category' => 'Anniversary',
                'seller' => 'BlissBox',
                'featured' => true,
                'popular' => false,
                'description' => 'Fresh rose petals in multiple colors with scented candles and decorative vase for romantic ambiance.'
            ],
            [
                'id' => 32,
                'name' => 'Couple Watches Set',
                'price' => 14999.00,
                'image' => 'https://images.unsplash.com/photo-1523170335258-f5ed11844a49?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
                'category' => 'Anniversary',
                'seller' => 'BlissBox',
                'featured' => false,
                'popular' => true,
                'description' => 'Matching luxury watches for couples with engraved casebacks and premium packaging for special occasions.'
            ],

            // Corporate Products (8 products)
            [
                'id' => 33,
                'name' => 'Executive Gift Hamper',
                'price' => 8999.00,
                'image' => 'https://images.unsplash.com/photo-1589829545856-d10d557cf95f?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
                'category' => 'Corporate',
                'seller' => 'BlissBox',
                'featured' => true,
                'popular' => true,
                'description' => 'Premium corporate gift hamper including gourmet items, desk accessories, and luxury treats for executives.'
            ],
            [
                'id' => 34,
                'name' => 'Branded Pen Set',
                'price' => 4599.00,
                'image' => 'https://images.unsplash.com/photo-1583485088034-697b5bc54ccd?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
                'category' => 'Corporate',
                'seller' => 'BlissBox',
                'featured' => true,
                'popular' => true,
                'description' => 'Luxury fountain pen set with company branding, premium ink, and presentation case for corporate gifting.'
            ],
            [
                'id' => 35,
                'name' => 'Corporate Diary Set',
                'price' => 3299.00,
                'image' => 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
                'category' => 'Corporate',
                'seller' => 'BlissBox',
                'featured' => true,
                'popular' => false,
                'description' => 'Premium leather-bound diary with company logo, gold-edged pages, and silk ribbon marker for executives.'
            ],
            [
                'id' => 36,
                'name' => 'Office Desk Organizer',
                'price' => 2899.00,
                'image' => 'https://images.unsplash.com/photo-1586953208448-b95a79798f07?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
                'category' => 'Corporate',
                'seller' => 'BlissBox',
                'featured' => false,
                'popular' => true,
                'description' => 'Executive desk organizer set including pen holder, document tray, and accessory compartments in walnut finish.'
            ],
            [
                'id' => 37,
                'name' => 'Corporate Chocolate Box',
                'price' => 2199.00,
                'image' => 'https://images.unsplash.com/photo-1549007994-cb92caebd54b?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
                'category' => 'Corporate',
                'seller' => 'BlissBox',
                'featured' => true,
                'popular' => false,
                'description' => 'Premium assorted chocolates in custom corporate packaging with company logo for client gifting.'
            ],
            [
                'id' => 38,
                'name' => 'Business Card Holder',
                'price' => 1599.00,
                'image' => 'https://images.unsplash.com/photo-1627123424574-724758594e93?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
                'category' => 'Corporate',
                'seller' => 'BlissBox',
                'featured' => false,
                'popular' => true,
                'description' => 'Genuine leather business card holder with multiple slots and professional design for networking events.'
            ],
            [
                'id' => 39,
                'name' => 'Corporate Gift Voucher',
                'price' => 10000.00,
                'image' => 'https://images.unsplash.com/photo-1554224155-6726b3ff858f?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
                'category' => 'Corporate',
                'seller' => 'BlissBox',
                'featured' => true,
                'popular' => false,
                'description' => 'Custom corporate gift voucher redeemable for various products and services with company branding.'
            ],
            [
                'id' => 40,
                'name' => 'Executive Notebook Set',
                'price' => 3899.00,
                'image' => 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
                'category' => 'Corporate',
                'seller' => 'BlissBox',
                'featured' => false,
                'popular' => true,
                'description' => 'Premium leather-bound notebook collection with company embossing, high-quality paper, and pen loop.'
            ]
        ]);
    }

    /**
     * Get products by category
     */
    public static function getProductsByCategory($category)
    {
        return self::getAllProducts()->where('category', $category)->values();
    }

    /**
     * Get product by ID
     */
    public static function getProductById($id)
    {
        return self::getAllProducts()->firstWhere('id', $id);
    }

    /**
     * Format price with Pakistani Rupees symbol
     */
    public static function formatPrice($price)
    {
        return '₨ ' . number_format($price, 2);
    }
}