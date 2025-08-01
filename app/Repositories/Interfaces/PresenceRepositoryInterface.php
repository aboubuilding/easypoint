<?php

namespace App\Repositories\Interfaces;
use App\Repositories\Interfaces\BaseRepositoryInterface;
use Illuminate\Support\Collection;
interface PresenceRepositoryInterface extends BaseRepositoryInterface
{

public function reportingParJour(): Collection;
public function reportingParSemaine(): Collection;
public function reportingParMois(): Collection;


}
