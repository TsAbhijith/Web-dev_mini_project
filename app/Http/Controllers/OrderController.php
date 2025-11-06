<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Order;
use App\Models\Book;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function checkout()
    {
        $user = Auth::user();
        $cart = $user->cart;

        if (!$cart || empty($cart->items)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $cartItems = [];
        $totalAmount = 0;

        foreach ($cart->items as $item) {
            $book = Book::find($item['book_id']);
            if ($book) {
                $cartItems[] = [
                    'book' => $book,
                    'quantity' => $item['quantity'],
                ];
                $totalAmount += $book->price * $item['quantity'];
            }
        }

        return view('checkout.index', compact('cartItems', 'totalAmount'));
    }

    public function placeOrder(Request $request)
    {
        $user = Auth::user();
        $cart = $user->cart;

        if (!$cart || empty($cart->items)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        DB::beginTransaction();
        try {
            $orderItems = [];
            $totalAmount = 0;

            foreach ($cart->items as $item) {
                $book = Book::lockForUpdate()->find($item['book_id']);

                if (!$book || $book->stock < $item['quantity']) {
                    DB::rollBack();
                    return redirect()->route('cart.index')->with('error', 'One or more books are out of stock or insufficient quantity.');
                }

                $orderItems[] = [
                    'book_id' => $book->id,
                    'title' => $book->title,
                    'author' => $book->author,
                    'price' => $book->price,
                    'quantity' => $item['quantity'],
                ];
                $totalAmount += $book->price * $item['quantity'];

                // Decrement book stock
                $book->decrement('stock', $item['quantity']);
            }

            $order = Order::create([
                'user_id' => $user->id,
                'total_amount' => $totalAmount,
                'status' => 'completed',
                'items' => $orderItems,
            ]);

            // Clear the cart
            $cart->update(['items' => []]);

            DB::commit();

            return redirect()->route('orders.show', $order->id)->with('success', 'Order placed successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('cart.index')->with('error', 'Failed to place order. Please try again.');
        }
    }

    public function index()
    {
        $orders = Auth::user()->orders()->latest()->get();
        return view('orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        $orderItems = [];
        foreach ($order->items as $item) {
            $book = Book::find($item['book_id']);
            $orderItems[] = [
                'book' => $book,
                'quantity' => $item['quantity'],
            ];
        }

        return view('orders.show', compact('order', 'orderItems'));
    }
}
