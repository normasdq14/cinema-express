<?php

namespace App\Services;

use App\Repositories\CinemaRepository;

class CinemaService extends BaseService
{
    protected CinemaRepository $cinemaRepo;

    public function __construct()
    {
        parent::__construct();
        $this->cinemaRepo = new CinemaRepository();
    }

    public function getAllCinemas(array $filters = [], int $perPage = 15)
    {
        return $this->cinemaRepo->getAllCinemas($filters, $perPage);
    }

    public function getActiveCinemas()
    {
        return $this->cinemaRepo->getActiveCinemas();
    }

    public function getCinemaDetail(int $id)
    {
        $cinema = $this->cinemaRepo->findById($id);
        if (!$cinema) {
            throw new \Exception('Cinema not found.');
        }
        return $cinema;
    }

    protected function getOrCreateCityId(string $cityName): int
    {
        $db = \Config\Database::connect();
        $city = $db->table('cities')->where('name', $cityName)->get()->getRow();
        if ($city) {
            return $city->id;
        }
        $db->table('cities')->insert(['name' => $cityName]);
        return $db->insertID();
    }

    public function createCinema(array $data): int
    {
        $cityId = $this->getOrCreateCityId($data['city']);
        return $this->cinemaRepo->create([
            'name'    => $data['name'],
            'address' => $data['address'],
            'city_id' => $cityId,
        ]);
    }

    public function updateCinema(int $id, array $data): bool
    {
        $cityId = $this->getOrCreateCityId($data['city']);
        return $this->cinemaRepo->update($id, [
            'name'    => $data['name'],
            'address' => $data['address'],
            'city_id' => $cityId,
        ]);
    }

    public function deleteCinema(int $id): bool
    {
        return (bool) $this->cinemaRepo->softDelete($id);
    }

    public function getPager()
    {
        return model(\App\Models\CinemaModel::class)->pager;
    }
}
