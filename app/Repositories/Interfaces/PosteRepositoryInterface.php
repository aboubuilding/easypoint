<?php

namespace App\Repositories\Interfaces;
use App\Repositories\Interfaces\BaseRepositoryInterface;

interface PosteRepositoryInterface extends BaseRepositoryInterface
{


 public function allWithEmployesCount(); 
	
}
