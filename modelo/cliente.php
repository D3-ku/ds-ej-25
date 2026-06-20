<?php

class Cliente{
    public $Nombre;
    public $Apellido;
    public $Pedidos = [];

    public function MostrarCliente(){
        echo "Nombre " . $this->Nombre . "<br>";
        echo "Apellido " . $this->Apellido . "<br>";
    
        foreach ($this->Pedidos as $pedido){
            echo "Numero " . $pedido->Numero . "<br>";
            echo "fecha " . $pedido->Fecha . "<br>";

            foreach ($pedido->Productos as $producto){
                echo "Nombre " . $producto->Nombre . "<br>";
                echo "Precio " . $producto->Precio . "<br>";
                echo "Stock " . $producto->Stock . "<br>";
            }

        }
    }
}