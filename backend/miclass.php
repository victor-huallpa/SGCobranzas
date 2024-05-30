<?php 
class operaciones extends pedirDatos{
    //atributos
    private $number1;
    private $number2;
    public $operating;
    public $result;

    public function __construct ($number1, $number2, $operating, $result){
        $this->number1 = $number1;
        $this->number2 = $number2;
        $this->operating = $operating;
        $this->result = $result;

        if ($this->operating === '+'){
            echo $this->suma();
        }else if ($this->operating === '-'){
            echo $this->resta();
        }else if ($this->operating === '/'){
            echo $this->divicion();
        }else if ($this->operating === '*'){
            echo $this->multiplicaion();
        }else if ($this->operating === 'exit'){
            return $this->result;
        }else{
            echo $this->default();
        }
    }
    private function suma (){
        $this->result = $this->number1 + $this->number2;
        return $this->result;
    }
    private function resta (){
        $this->result = $this->number1 - $this->number2;
        return $this->result;
    }
    private function divicion (){
        $this->result = $this->number1 / $this->number2;
        return $this->result;
    }
    private function multiplicaion (){
        $this->result = $this->number1 * $this->number2;
        return $this->result;
    }
    private function default (){
        $this->result = "la operaicon que deseas realizar esta en aun en proceso o no es corracta intenta de nuevo";
        return $this->result;
    }

}
class pedirDatos  {
    private $dato1;
    private $dato2;
    public function __construct($dato1, $dato2){
        $this->dato1 = $dato1;
        $this->dato1 = $dato2;
    }
    public function inputD(){
        echo "ingerese la operacion  a realizar: ";
        $signo = trim(fgets(STDIN));
        echo "ingrese un numero: ";
        $this->dato1 = trim(fgets(STDIN));
        echo "ingrese OTRO numero: ";
        $this->dato2 = trim(fgets(STDIN));
    }
}
echo "la operacion que desea realizar\n ingrese solo el signo: \n -, +, *. /";

$calcular = new operaciones('', '', '', '');
?>