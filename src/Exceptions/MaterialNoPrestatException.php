<?php
namespace App\Exceptions;
use Exception;

/** Excepció per indicar que s'intenta retornar un material sense préstec actiu. */
class MaterialNoPrestatException extends Exception {}
