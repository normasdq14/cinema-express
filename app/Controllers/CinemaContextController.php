<?php

namespace App\Controllers;

use App\Services\CinemaContext;

class CinemaContextController extends BaseController
{
    public function checkSwitch()
    {
        $newCinemaId = (int)$this->request->getPost('cinema_id');
        $cart = session()->get('food_cart') ?? [];
        $cartCinemaId = session()->get('food_cart_cinema_id');

        if (!empty($cart) && $cartCinemaId && $cartCinemaId !== $newCinemaId) {
            $cinemaRepo = new \App\Repositories\CinemaRepository();
            $oldCinema = $cinemaRepo->findById($cartCinemaId);
            $newCinema = $cinemaRepo->findById($newCinemaId);
            
            return $this->response->setJSON([
                'requires_confirmation' => true,
                'old_cinema_name' => $oldCinema->name ?? 'Unknown',
                'new_cinema_name' => $newCinema->name ?? 'Unknown',
                'new_cinema_id' => $newCinemaId,
                'csrf_hash' => csrf_hash()
            ]);
        }

        return $this->response->setJSON([
            'requires_confirmation' => false,
            'csrf_hash' => csrf_hash()
        ]);
    }

    public function setCinema()
    {
        $cinemaId = (int)$this->request->getPost('cinema_id');
        $clearCart = $this->request->getPost('clear_cart') === 'true';
        $redirectUrl = $this->request->getPost('redirect_url') ?? base_url();

        if ($cinemaId) {
            $cinemaRepo = new \App\Repositories\CinemaRepository();
            $cinema = $cinemaRepo->findById($cinemaId);
            if ($cinema) {
                CinemaContext::setCinema($cinema);
                
                if ($clearCart) {
                    session()->remove('food_cart');
                    session()->remove('food_cart_cinema_id');
                }
            }
        }

        if ($this->request->isAJAX()) {
            return $this->response->setJSON(['success' => true]);
        }

        return redirect()->to($redirectUrl)->with('success', 'Cinema context updated.');
    }
}
