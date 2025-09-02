<?php
 class quarto{

 private $numero;
 private $preco;
}
class standard extends quarto{
    public function getpreco(): float{
        return $this->preco = 300.00;
    }
}
class deluxe extends quarto{
public $hospedes;
    public function getpreco($hospedes): float{
        if($hospedes >2){
        return $this->preco = (300.00 * 1.2)* 1.1;
    }else
        return $this->preco = 300.00 * 1.2;
}
}
class suite extends quarto{
    public $hospedes;
    public function getpreco($dia): float{
        if($dia = 1 || $dia = 7){
        return $this->preco = (300.00 * 1.5)* 1.5;
    }else
        return $this->preco = 300.00 * 1.5;
}
}





$quartoStandard = new standard();
echo "Preço Standard: R$ " . $quartoStandard->getpreco() . "<br>";

$quartoDeluxe = new deluxe();
echo "Preço Deluxe (3 hóspedes): R$ " . $quartoDeluxe->getpreco(3) . "<br>";

$quartoSuite = new suite();
echo "Preço Suite (domingo): R$ " . $quartoSuite->getpreco(1) . "<br>";



?>


