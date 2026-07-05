<?php

namespace App\Controllers\Customer;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\FoodCategoryModel;
use App\Models\StudioModel;
use App\Repositories\FoodItemRepository;
use App\Services\FoodOrderService;
use Config\FoodBeverage;

class FoodController extends BaseController
{
    protected $foodCategoryModel;
    protected FoodItemRepository $foodItemRepo;

    public function __construct()
    {
        $this->foodCategoryModel = new FoodCategoryModel();
        $this->foodItemRepo = new FoodItemRepository();
    }

    public function index()
    {
        $cinemaId = \App\Services\CinemaContext::id();
        if (!$cinemaId) {
            // Require cinema selection
            return view('customer/food/menu', [
                'title' => 'Food & Beverage Menu',
                'require_cinema' => true
            ]);
        }

        // Get active categories
        $categories = $this->foodCategoryModel->where('is_active', 1)->findAll();
        
        // Get active items for this cinema
        $items = $this->foodItemRepo->getActiveItems();
        
        $itemsByCategory = [];
        foreach ($items as $item) {
            $itemsByCategory[$item->category_id][] = $item;
        }

        $data = [
            'title' => 'Food & Beverage Menu',
            'categories' => $categories,
            'itemsByCategory' => $itemsByCategory,
            'require_cinema' => false,
            'cinema_id' => $cinemaId
        ];

        return view('customer/food/menu', $data);
    }

    public function cart()
    {
        $cinemaId = \App\Services\CinemaContext::id();
        if (!$cinemaId) {
            return redirect()->to('food/menu')->with('error', 'Please select a cinema first.');
        }

        $cart = session()->get('food_cart') ?? [];
        $cartCinemaId = session()->get('food_cart_cinema_id');

        if ($cartCinemaId && $cartCinemaId != $cinemaId) {
            return view('customer/food/cart', [
                'title' => 'My Cart',
                'cinema_mismatch' => true
            ]);
        }

        $cartItems = [];
        $total = 0;
        
        foreach ($cart as $itemId => $qty) {
            $item = $this->foodItemRepo->findItem($itemId);
            if ($item) {
                $subtotal = $item->price * $qty;
                $total += $subtotal;
                $cartItems[] = [
                    'id' => $item->id,
                    'name' => $item->name,
                    'image' => $item->image,
                    'price' => $item->price,
                    'stock' => $item->stock,
                    'quantity' => $qty,
                    'subtotal' => $subtotal
                ];
            }
        }

        $data = [
            'title' => 'My Cart',
            'cartItems' => $cartItems,
            'total' => $total,
            'cinema_mismatch' => false
        ];

        return view('customer/food/cart', $data);
    }

    // AJAX Endpoint
    public function addToCart()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403)->setJSON(['success' => false, 'message' => 'Invalid request']);
        }

        $cinemaId = \App\Services\CinemaContext::id();
        if (!$cinemaId) {
            return $this->response->setJSON(['success' => false, 'message' => 'Please select a cinema first.']);
        }

        $itemId = (int)$this->request->getPost('item_id');
        $qty = (int)$this->request->getPost('quantity');

        if ($qty <= 0) $qty = 1;

        $item = $this->foodItemRepo->findItem($itemId);
        if (!$item) {
            return $this->response->setJSON(['success' => false, 'message' => 'Item not found or unavailable at this cinema.']);
        }

        $cart = session()->get('food_cart') ?? [];
        $cartCinemaId = session()->get('food_cart_cinema_id');

        if ($cartCinemaId && $cartCinemaId != $cinemaId) {
            return $this->response->setJSON(['success' => false, 'message' => 'mismatch']);
        }

        $currentQty = $cart[$itemId] ?? 0;
        $newQty = $currentQty + $qty;

        if ($newQty > $item->stock) {
            return $this->response->setJSON(['success' => false, 'message' => 'Not enough stock. Available: ' . $item->stock]);
        }

        $cart[$itemId] = $newQty;
        session()->set('food_cart', $cart);
        session()->set('food_cart_cinema_id', $cinemaId);

        return $this->response->setJSON([
            'success' => true, 
            'message' => 'Item added to cart.',
            'cart_count' => array_sum($cart)
        ]);
    }

    // AJAX Endpoint
    public function updateCart()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403)->setJSON(['success' => false, 'message' => 'Invalid request']);
        }

        $cinemaId = \App\Services\CinemaContext::id();
        $itemId = (int)$this->request->getPost('item_id');
        $qty = (int)$this->request->getPost('quantity');

        $cart = session()->get('food_cart') ?? [];

        if ($qty <= 0) {
            unset($cart[$itemId]);
        } else {
            $item = $this->foodItemRepo->findItem($itemId);
            if (!$item) {
                return $this->response->setJSON(['success' => false, 'message' => 'Item not found.']);
            }
            if ($qty > $item->stock) {
                return $this->response->setJSON(['success' => false, 'message' => 'Not enough stock. Available: ' . $item->stock, 'current_qty' => $cart[$itemId] ?? 0]);
            }
            $cart[$itemId] = $qty;
        }

        if (empty($cart)) {
            session()->remove('food_cart');
            session()->remove('food_cart_cinema_id');
        } else {
            session()->set('food_cart', $cart);
        }

        // Recalculate totals
        $total = 0;
        $itemSubtotal = 0;
        foreach ($cart as $id => $q) {
            $i = $this->foodItemRepo->findItem($id);
            if ($i) {
                $total += $i->price * $q;
                if ($id == $itemId) $itemSubtotal = $i->price * $q;
            }
        }

        return $this->response->setJSON([
            'success' => true,
            'cart_count' => array_sum($cart),
            'item_subtotal' => number_format($itemSubtotal, 0, ',', '.'),
            'total' => number_format($total, 0, ',', '.')
        ]);
    }

    // AJAX Endpoint
    public function removeCart()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403)->setJSON(['success' => false, 'message' => 'Invalid request']);
        }

        $cinemaId = \App\Services\CinemaContext::id();
        $itemId = (int)$this->request->getPost('item_id');
        $cart = session()->get('food_cart') ?? [];

        if (isset($cart[$itemId])) {
            unset($cart[$itemId]);
            if (empty($cart)) {
                session()->remove('food_cart');
                session()->remove('food_cart_cinema_id');
            } else {
                session()->set('food_cart', $cart);
            }
        }

        // Recalculate totals
        $total = 0;
        foreach ($cart as $id => $q) {
            $i = $this->foodItemRepo->findItem($id);
            if ($i) $total += $i->price * $q;
        }

        return $this->response->setJSON([
            'success' => true,
            'cart_count' => array_sum($cart),
            'total' => number_format($total, 0, ',', '.')
        ]);
    }

    // AJAX Endpoint
    public function clearCart()
    {
        session()->remove('food_cart');
        session()->remove('food_cart_cinema_id');
        return $this->response->setJSON(['success' => true]);
    }

    public function checkout()
    {
        $cinemaId = \App\Services\CinemaContext::id();
        $cartCinemaId = session()->get('food_cart_cinema_id');

        if (!$cinemaId || ($cartCinemaId && $cartCinemaId != $cinemaId)) {
            return redirect()->to('food/cart')->with('error', 'Cinema mismatch. Please review your cart.');
        }

        $cart = session()->get('food_cart') ?? [];
        if (empty($cart)) {
            return redirect()->to('food/menu')->with('error', 'Your cart is empty.');
        }

        $cartItems = [];
        $total = 0;
        
        foreach ($cart as $itemId => $qty) {
            $item = $this->foodItemRepo->findItem($itemId);
            if ($item) {
                if ($qty > $item->stock) {
                    return redirect()->to('food/cart')->with('error', 'Not enough stock for ' . $item->name . '. Please update your cart.');
                }
                $subtotal = $item->price * $qty;
                $total += $subtotal;
                $cartItems[] = [
                    'item' => $item,
                    'quantity' => $qty,
                    'subtotal' => $subtotal
                ];
            }
        }

        $studioModel = new StudioModel();
        $studios = $studioModel->where('cinema_id', $cinemaId)->findAll(); // Only show studios for this cinema
        
        $configFoodBev = new FoodBeverage();

        $data = [
            'title' => 'Checkout F&B',
            'cartItems' => $cartItems,
            'total' => $total,
            'studios' => $studios,
            'deliveryFee' => $configFoodBev->deliveryFee
        ];

        return view('customer/food/checkout', $data);
    }

    public function processCheckout()
    {
        $cinemaId = \App\Services\CinemaContext::id();
        $cart = session()->get('food_cart') ?? [];
        if (empty($cart)) {
            return redirect()->to('food/menu')->with('error', 'Your cart is empty.');
        }

        $notes = $this->request->getPost('notes');
        $pickupMethod = $this->request->getPost('pickup_method');
        $studioId = $this->request->getPost('studio_id');
        $seatNumber = $this->request->getPost('seat_number');
        $specialRequest = $this->request->getPost('special_request');
        $userId = session()->get('userId');

        if (!in_array($pickupMethod, ['pickup_counter', 'deliver_to_seat'])) {
            return redirect()->back()->withInput()->with('error', 'Invalid pickup method.');
        }

        if ($pickupMethod === 'deliver_to_seat') {
            if (empty($studioId) || empty($seatNumber)) {
                return redirect()->back()->withInput()->with('error', 'Studio and Seat Number are required for Deliver To Seat.');
            }
        }

        try {
            $transactionUuid = 'TXN-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(4)));
            $foodOrderService = new FoodOrderService();
            $result = $foodOrderService->createOrder(
                $userId,
                $cinemaId,
                $cart,
                $pickupMethod,
                empty($studioId) ? null : (int)$studioId,
                empty($seatNumber) ? null : $seatNumber,
                $notes,
                $specialRequest,
                'midtrans', // payment method
                'pending',   // status
                $transactionUuid
            );

            \App\Services\AuditLogService::log(
                'customer_food_checkout',
                'food',
                'Customer created food order ' . $result['order_number'],
                null, null, 'info',
                $result['order_number'],
                $transactionUuid
            );

            // Fetch user info for Midtrans
            $db = \Config\Database::connect();
            $user = $db->table('users')->where('id', $userId)->get()->getRow();
            
            // Build item details for Midtrans (Required for GoPay/QRIS)
            $itemDetails = [];
            foreach ($cart as $itemId => $qty) {
                $item = $this->foodItemRepo->findItem($itemId);
                if ($item) {
                    $itemDetails[] = [
                        'id'       => (string)$item->id,
                        'price'    => (int)$item->price,
                        'quantity' => (int)$qty,
                        'name'     => substr($item->name, 0, 50)
                    ];
                }
            }
            
            $configFoodBev = new \Config\FoodBeverage();
            $deliveryFee = ($pickupMethod === 'deliver_to_seat') ? $configFoodBev->deliveryFee : 0;
            if ($deliveryFee > 0) {
                $itemDetails[] = [
                    'id'       => 'FEE-DELIVERY',
                    'price'    => (int)$deliveryFee,
                    'quantity' => 1,
                    'name'     => 'Delivery to Seat Fee'
                ];
            }

            $orderObj = (object)[
                'order_number' => $result['order_number'],
                'total_amount' => $result['grand_total'],
                'name'         => $user->name ?? 'Customer',
                'email'        => $user->email ?? 'customer@example.com',
                'item_details' => $itemDetails
            ];

            $midtransService = new \App\Services\MidtransService();
            $snapToken = $midtransService->generateSnapTokenForFood($orderObj);

            if (!$snapToken) {
                throw new \Exception("Failed to generate payment token from Midtrans. Please try again.");
            }

            // Update snap_token
            $foodOrderModel = new \App\Models\FoodOrderModel();
            $foodOrderModel->update($result['order_id'], ['snap_token' => $snapToken]);

            // Clear Cart
            session()->remove('food_cart');
            session()->remove('food_cart_cinema_id');

            // Redirect to Midtrans payment page
            return redirect()->to(base_url('food/payment/' . $result['order_number']))->with('success', 'Order created successfully!');

        } catch (\Exception $e) {
            \App\Services\AuditLogService::log(
                'food_checkout_error',
                'food',
                'Food Order Checkout Error: ' . $e->getMessage(),
                null, null, 'error'
            );
            return redirect()->to('food/cart')->with('error', $e->getMessage());
        }
    }
}
