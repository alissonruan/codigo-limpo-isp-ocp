<?php

// Open-Closed Principle - Princípio aberto-fechado

interface ShapeInterface
{
    public function area();
}

class Circle implements ShapeInterface
{
    public function area($getRadius)
    {
        return pi() * pow($this->$getRadius, 2);
    }

    public function getRadius()
    {
        return area();
    }
}

class Rectangle implements ShapeInterface
{
    public function area($getWidth, $getHeight)
    {
        return $this->$getWidth * $this->$getHeight;
    }

    public function getArea()
    {
        return area();
    }
}

class Square implements ShapeInterface
{
    public function area($getBase)
    {
        return pow($this->$getBase, 2);
    }

    public function getBase()
    {
        return area();
    }
}

class AreaCalculator 
{
    public function calculate(ShapeInterface $shape) 
    {
        return $shape->area();
    }
}