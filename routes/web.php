<?php

session_start();

if(!isset($_COOKIE["driver"])){
    setcookie("driver","Анастасія",time()+1000);
}

$driverName = "Анастасія";
$carClass = "Суперкар";
$carLevel = 5;

echo "<h3>🔥 Водій та автомобіль:</h3>";
echo "Привіт, я " . $driverName . " 🚗, керую " . $carClass . " рівня " . $carLevel . " 🏎️.<br>";

$garage = ["Алекс", "Боб", "Кейт"];
$garage[] = "Джон";
echo "Гараж 🏠: " . implode(", ", $garage) . "<br>";

$carStats = ["Потужність"=>500,"Швидкість"=>320,"Маневреність"=>90];
echo "Швидкість машини 🏎️: " . $carStats["Швидкість"] . " км/год<br>";

$featuresString = "ABS|ESP|Круїз-контроль";
$featuresArray = explode("|", $featuresString);
echo "Функції машини ⚙️: " . implode(", ", $featuresArray) . "<br>";

$garageTreasure = "бензин";
$$garageTreasure = 50;
echo "Паливо ⛽: $бензин літрів<br>";

$fuel = "50";
$requiredFuel = 50;
echo ($fuel === $requiredFuel) ? "Паливо і тип збігаються ⛽<br>" : "Паливо чисельно достатнє, але тип різний ⛽<br>";


echo "<h3>🚗 Автомобілі та гонки (ООП):</h3>";

interface RacerInterface {
    public function race($track);
}

trait RefuelTrait {
    public function refuel($liters) {
        echo "{$this->driverName} заправляє машину ⛽: {$liters} літрів!<br>";
    }
}

class Car {
    public $driverName;
    private $engineHealth;
    protected $fuel;

    public function __construct($driverName, $engineHealth=100, $fuel=50) {
        $this->driverName = $driverName;
        $this->engineHealth = $engineHealth;
        $this->fuel = $fuel;
    }

    public function drive($speed) {
        echo "{$this->driverName} їде зі швидкістю {$speed} км/год 🏎️!<br>";
    }

    public static function teamName() {
        return "Гоночна Ліга 🚦";
    }

    public function __toString() {
        return "{$this->driverName} (паливо: {$this->fuel} л)";
    }
}

class SportsCar extends Car {
    private $features = [];

    public function __construct($driverName) {
        parent::__construct($driverName, 80, 120);
    }

    public function addFeature($feature) {
        $this->features[] = $feature;
    }

    public function showFeatures() {
        echo "{$this->driverName} має функції ⚙️: " . implode(", ", $this->features) . "<br>";
    }
}

class SUV extends Car implements RacerInterface {
    use RefuelTrait;

    public function race($track) {
        echo "{$this->driverName} стартує на трасі 🏁: {$track}!<br>";
    }
}

class Garage {
    private static $instance;
    public $cars = [];

    private function __construct() {}

    public static function getInstance() {
        if (!self::$instance) {
            self::$instance = new Garage();
        }
        return self::$instance;
    }

    public function addCar(Car $car) {
        $this->cars[] = $car->driverName;
    }
}

$sportsCar = new SportsCar("Алекс");
$sportsCar->addFeature("ABS");
$sportsCar->addFeature("Круїз-контроль");
$sportsCar->showFeatures();

$suv = new SUV("Боб");
$suv->race("Нью-Йорк 🏙️");
$suv->refuel(30);

echo "Команда: " . Car::teamName() . "<br>";

echo "Машина у вигляді рядка: " . $sportsCar . "<br>";

$garageInstance = Garage::getInstance();
$garageInstance->addCar($sportsCar);
$garageInstance->addCar($suv);
echo "В гаражі 🚗: " . implode(", ", $garageInstance->cars) . "<br>";


echo "<h3>🛣️ Вибір траси через HTTP-запити:</h3>";

class TrackRequest {
    public function get($key,$default=null){ return $_GET[$key] ?? $default; }
    public function post($key,$default=null){ return $_POST[$key] ?? $default; }
    public function request($key,$default=null){ return $_REQUEST[$key] ?? $default; }
}

$req = new TrackRequest();
$trackName = $req->get("track","Невідома траса 🛣️");
echo "Ви обрали трасу: $trackName<br>";

if(isset($_COOKIE["driver"])){
    echo "Водій із cookie 🚦: ".$_COOKIE["driver"]."<br>";
}

if(isset($_SESSION["race"])){
    echo $_SESSION["race"]." 🏁<br>";
} else {
    $_SESSION["race"] = "Початок гонки! 🏎️";
    echo $_SESSION["race"]."<br>";
}

echo '<form method="get">
        Оберіть трасу: <input name="track" placeholder="Наприклад: Нюрбургрінг 🏁">
        <button type="submit">Старт гонки 🏎️</button>
      </form>';

echo "<h4>🏁 Реєстрація на гонку (POST):</h4>";

echo '<form method="post">
        Імʼя гонщика: <input name="racer" placeholder="Наприклад: Макс">
        <button type="submit">Зареєструватися 🚗</button>
      </form>';

      $racerName = $req->post("racer");

if($racerName){

    $_SESSION["last_racer"] = $racerName;

    setcookie("last_racer_cookie", $racerName, time()+1000);

    $garageInstance->cars[] = $racerName;

    echo "<hr>";
    echo "<h4>✅ Дані збережено:</h4>";
    echo "Імʼя з POST: $racerName <br>";
    echo "Збережено в сесію: " . $_SESSION["last_racer"] . "<br>";
    echo "Тепер у гаражі 🚗: " . implode(", ", $garageInstance->cars) . "<br>";
}
?>
