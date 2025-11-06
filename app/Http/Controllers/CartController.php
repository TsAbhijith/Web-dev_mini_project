<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Cart;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $cart = $user->cart ?? Cart::create(['user_id' => $user->id, 'items' => []]);

        $cartItems = [];
        if ($cart->items) {
            foreach ($cart->items as $item) {
                $book = Book::find($item['book_id']);
                if ($book) {
                    $cartItems[] = [
                        'book' => $book,
                        'quantity' => $item['quantity'],
                    ];
                }
            }
        }

        return view('cart.index', compact('cartItems'));
    }

    public function add(Request $request, Book $book)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $user = Auth::user();
        $cart = $user->cart;

        if (!$cart) {
            $cart = Cart::create(['user_id' => $user->id, 'items' => []]);
        }

        $items = $cart->items ?? [];
        $found = false;

        foreach ($items as $key => $item) {
            if ($item['book_id'] == $book->id) {
                $items[$key]['quantity'] += $request->quantity;
                $found = true;
                break;
            }
        }

        if (!$found) {
            $items[] = [
                'book_id' => $book->id,
                'quantity' => $request->quantity,
            ];
        }

        $cart->update(['items' => $items]);

        return back()->with('success', 'Book added to cart!');
    }

    public function update(Request $request, Book $book)
    {
        $request->validate([
            'quantity' => 'required|integer|min:0',
        ]);

        $user = Auth::user();
        $cart = $user->cart;

        if (!$cart) {
            return back()->with('error', 'Cart not found.');
        }

        $items = $cart->items ?? [];

        foreach ($items as $key => $item) {
            if ($item['book_id'] == $book->id) {
                if ($request->quantity > 0) {
                    $items[$key]['quantity'] = $request->quantity;
                } else {
                    unset($items[$key]);
                }
                break;
            }
        }

        $cart->update(['items' => array_values($items)]); // Re-index array

        return back()->with('success', 'Cart updated!');
    }

    public function remove(Book $book)
    {
        $user = Auth::user();
        $cart = $user->cart;

        if (!$cart) {
            return back()->with('error', 'Cart not found.');
        }

        $items = $cart->items ?? [];

        foreach ($items as $key => $item) {
            if ($item['book_id'] == $book->id) {
                unset($items[$key]);
                break;
            }
        }

        $cart->update(['items' => array_values($items)]); // Re-index array

        return back()->with('success', 'Book removed from cart!');
    }
}
