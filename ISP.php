<?php

// Interface Segregation Principle - Princípio da segregação de interfaces

interface Worker 
{
    public function work();
}

/*interface LivingWorker extends Worker
{
    public function eat();
}*/

/*interface MechaWorker
{
    public function recharge();
}*/

interface Eating
{
    public function eat();
}

interface ToConnect
{
    public function connect();
}

class HumanEating implements Eating
{
    public function eat() 
    {
        echo "Human eating";
    }
}

class HumanWorker implements Worker //LivingWorker 
{
    public function work()
    {
        echo "Human working";
    }
}

class RobotConection implements ToConnect
{
    public function connect()
    {
        echo "Robot connected";
    }
}

class RobotWorker implements Worker
{

    public function work()
    {
        echo "Robot working";
    }
}