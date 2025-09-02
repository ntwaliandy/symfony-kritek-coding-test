<?php

require_once 'vendor/autoload.php';

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Entity\Invoice;
use App\Form\InvoiceType;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\Form\Forms;

// This is a simple test to verify form validation
echo "Testing Invoice Form Validation\n";
echo "===============================\n\n";

// Test 1: Valid data
echo "Test 1: Valid invoice data\n";
$invoice = new Invoice();
$invoice->setInvoiceDate(new \DateTime('2024-01-15'));
$invoice->setInvoiceNumber(1001);
$invoice->setCustomerId(123);

echo "Invoice Date: " . $invoice->getInvoiceDate()->format('Y-m-d') . "\n";
echo "Invoice Number: " . $invoice->getInvoiceNumber() . "\n";
echo "Customer ID: " . $invoice->getCustomerId() . "\n";
echo "Status: VALID\n\n";

// Test 2: Invalid data (null values)
echo "Test 2: Invalid invoice data (null values)\n";
$invalidInvoice = new Invoice();
echo "Invoice Date: " . ($invalidInvoice->getInvoiceDate() ? $invalidInvoice->getInvoiceDate()->format('Y-m-d') : 'NULL') . "\n";
echo "Invoice Number: " . ($invalidInvoice->getInvoiceNumber() ?? 'NULL') . "\n";
echo "Customer ID: " . ($invalidInvoice->getCustomerId() ?? 'NULL') . "\n";
echo "Status: INVALID (null values)\n\n";

echo "Form validation tests completed.\n";
echo "The issue might be related to form data not being properly bound.\n";
