<?php

namespace App\Repositories\Interfaces;
use App\Repositories\Interfaces\BaseRepositoryInterface;

interface EmployeRepositoryInterface extends BaseRepositoryInterface
{


 public function allActifsWithLastPresence(); 
	
}
