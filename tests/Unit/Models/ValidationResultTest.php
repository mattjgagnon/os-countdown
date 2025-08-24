<?php

namespace Tests\Unit\Models;

use App\Models\ValidationResult;
use PHPUnit\Framework\TestCase;

class ValidationResultTest extends TestCase
{
    public function testValidResult()
    {
        $result = new ValidationResult(true);
        
        $this->assertTrue($result->isValid());
        $this->assertEmpty($result->getErrors());
    }

    public function testInvalidResultWithErrors()
    {
        $errors = ['Title is required', 'Invalid date format'];
        $result = new ValidationResult(false, $errors);
        
        $this->assertFalse($result->isValid());
        $this->assertEquals($errors, $result->getErrors());
        $this->assertCount(2, $result->getErrors());
    }

    public function testInvalidResultWithoutErrors()
    {
        $result = new ValidationResult(false);
        
        $this->assertFalse($result->isValid());
        $this->assertEmpty($result->getErrors());
    }

    public function testAddError()
    {
        $result = new ValidationResult(true);
        $result->addError('New error');
        
        $this->assertFalse($result->isValid());
        $this->assertContains('New error', $result->getErrors());
        $this->assertCount(1, $result->getErrors());
    }

    public function testAddMultipleErrors()
    {
        $result = new ValidationResult(true);
        $result->addError('First error');
        $result->addError('Second error');
        
        $this->assertFalse($result->isValid());
        $this->assertContains('First error', $result->getErrors());
        $this->assertContains('Second error', $result->getErrors());
        $this->assertCount(2, $result->getErrors());
    }

    public function testGetFirstError()
    {
        $errors = ['First error', 'Second error'];
        $result = new ValidationResult(false, $errors);
        
        $this->assertEquals('First error', $result->getFirstError());
    }

    public function testGetFirstErrorReturnsNullWhenNoErrors()
    {
        $result = new ValidationResult(true);
        
        $this->assertNull($result->getFirstError());
    }

    public function testHasErrors()
    {
        $result = new ValidationResult(false, ['Some error']);
        
        $this->assertTrue($result->hasErrors());
    }

    public function testHasErrorsReturnsFalseWhenNoErrors()
    {
        $result = new ValidationResult(true);
        
        $this->assertFalse($result->hasErrors());
    }
}
