<?php

namespace App\Controller;

use App\Entity\Invoice;
use App\Form\InvoiceType;
use App\Repository\InvoiceRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class InvoiceController extends AbstractController
{
    #[Route('/', name: 'app_invoice_index', methods: ['GET'])]
    public function index(InvoiceRepository $invoiceRepository): Response
    {
        return $this->render('invoice/index.html.twig', [
            'invoices' => $invoiceRepository->findAll(),
        ]);
    }

    #[Route('/invoice/new', name: 'app_invoice_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $invoice = new Invoice();
        $form = $this->createForm(InvoiceType::class, $invoice);
        $form->handleRequest($request);

        if ($form->isSubmitted()) {
            // Debug: Log form data
            $formData = $request->request->get('invoice');
            if ($formData) {
                $this->addFlash('info', 'Form submitted with data: ' . json_encode($formData));
            }

            if ($form->isValid()) {
                try {
                    // Debug: Log entity data before persist
                    $this->addFlash('info', 'Entity data before persist: ' .
                        'Date=' . ($invoice->getInvoiceDate() ? $invoice->getInvoiceDate()->format('Y-m-d') : 'NULL') .
                        ', Number=' . ($invoice->getInvoiceNumber() ?? 'NULL') .
                        ', Customer=' . ($invoice->getCustomerId() ?? 'NULL'));

                    $entityManager->persist($invoice);
                    $entityManager->flush();

                    $this->addFlash('success', 'Invoice created successfully!');

                    return $this->redirectToRoute('app_invoice_index');
                } catch (\Exception $e) {
                    $this->addFlash('error', 'Error creating invoice: ' . $e->getMessage());
                }
            } else {
                $errors = [];
                foreach ($form->getErrors(true) as $error) {
                    $errors[] = $error->getMessage();
                }
                $this->addFlash('error', 'Form validation errors: ' . implode(', ', $errors));
            }
        }

        return $this->render('invoice/new.html.twig', [
            'invoice' => $invoice,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/invoice/{id}', name: 'app_invoice_show', methods: ['GET'])]
    public function show(int $id, InvoiceRepository $invoiceRepository): Response
    {
        $invoice = $invoiceRepository->find($id);

        if (!$invoice) {
            throw $this->createNotFoundException('Invoice not found');
        }

        return $this->render('invoice/show.html.twig', [
            'invoice' => $invoice,
        ]);
    }
}
