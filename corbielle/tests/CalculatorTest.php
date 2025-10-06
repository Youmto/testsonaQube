 <?php
use PHPUnit\Framework\TestCase;
use Corbielle\App\Calculator;

class CalculatorTest extends TestCase
{
    public function testAddition()
    {
        $calc = new Calculator();
        $this->assertEquals(5, $calc->addition(2, 3));
    }

    public function testSubtraction()
    {
        $calc = new Calculator();
        $this->assertEquals(1, $calc->subtraction(3, 2));
    }

    public function testMultiplication()
    {
        $calc = new Calculator();
        $this->assertEquals(6, $calc->multiplication(2, 3));
    }

    // ✅ TDD : Test de division (méthode pas encore implémentée)
    public function testDivision()
    {
        $calc = new Calculator();
        $this->assertEquals(2, $calc->division(6, 3));
    }

    // Cas division par zéro
    public function testDivisionByZero()
    {
        $this->expectException(\InvalidArgumentException::class);

        $calc = new Calculator();
        $calc->division(5, 0);
    }
}
