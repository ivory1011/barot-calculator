<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>FAITH Calculator</title>

<style>
body {
    font-family: Arial;
    display: flex;
    justify-content: center;
    margin-top: 50px;
    background: #e11fbe;
}

.calculator {
    background: #222;
    padding: 50px;
    border-radius: 15px;
    width: 260px;
}

.display {
    width: 100%;
    height: 50px;
    font-size: 22px;
    margin-bottom: 10px;
    text-align: right;
    padding: 10px;
    border-radius: 8px;
    border: none;
}

.buttons {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 10px;
}

button {
    padding: 15px;
    font-size: 18px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
}

.operator { background: orange; }
.equal { background: green; color: white; }
.clear { background: red; color: white; }
</style>

</head>
<body>

<div class="calculator">
<form method="POST">

<input type="text" name="display" class="display"
value="<?php echo $_POST['display'] ?? ''; ?>" readonly>

<div class="buttons">

<button type="submit" name="btn" value="7">7</button>
<button type="submit" name="btn" value="8">8</button>
<button type="submit" name="btn" value="9">9</button>
<button type="submit" name="btn" value="divide" class="operator">÷</button>

<button type="submit" name="btn" value="4">4</button>
<button type="submit" name="btn" value="5">5</button>
<button type="submit" name="btn" value="6">6</button>
<button type="submit" name="btn" value="multiply" class="operator">×</button>

<button type="submit" name="btn" value="1">1</button>
<button type="submit" name="btn" value="2">2</button>
<button type="submit" name="btn" value="3">3</button>
<button type="submit" name="btn" value="subtract" class="operator">−</button>

<button type="submit" name="btn" value="0">0</button>
<button type="submit" name="btn" value="clear" class="clear">C</button>
<button type="submit" name="btn" value="equals" class="equal">=</button>
<button type="submit" name="btn" value="add" class="operator">+</button>

</div>
</form>

<?php

class CalcClass {
    public $num1;
    public $num2;
    public $operation;

    public function __construct($num1, $num2, $operation) {
        $this->num1 = $num1;
        $this->num2 = $num2;
        $this->operation = $operation;
    }

    public function calculate() {
        switch ($this->operation) {
            case 'add': return $this->num1 + $this->num2;
            case 'subtract': return $this->num1 - $this->num2;
            case 'multiply': return $this->num1 * $this->num2;
            case 'divide': return $this->num2 != 0 ? $this->num1 / $this->num2 : "Error";
        }
    }
}

session_start();

if (!isset($_SESSION['expression'])) {
    $_SESSION['expression'] = "";
}

if (isset($_POST['btn'])) {
    $btn = $_POST['btn'];

    if (is_numeric($btn)) {
        $_SESSION['expression'] .= $btn;
    } elseif ($btn == 'clear') {
        $_SESSION['expression'] = "";
    } elseif ($btn == 'add' || $btn == 'subtract' || $btn == 'multiply' || $btn == 'divide') {
        $_SESSION['expression'] .= " " . $btn . " ";
    } elseif ($btn == 'equals') {

        $parts = explode(" ", $_SESSION['expression']);

        if (count($parts) == 3) {
            $calc = new CalcClass($parts[0], $parts[2], $parts[1]);
            $_SESSION['expression'] = $calc->calculate();
        }
    }

    echo "<script>document.getElementsByName('display')[0].value = '" . $_SESSION['expression'] . "';</script>";
}

?>

</div>

</body>
</html>