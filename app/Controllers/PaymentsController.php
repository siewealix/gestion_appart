<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Flash;
use App\Core\Validator;
use App\Models\AuditLog;
use App\Models\Lease;
use App\Models\Payment;
use App\Models\Setting;
use Dompdf\Dompdf;

class PaymentsController extends Controller
{
    public function index(): void
    {
        $search = trim($_GET['q'] ?? '');
        $payments = Payment::all($search);
        $this->view('payments/index', ['payments' => $payments, 'search' => $search]);
    }

    public function create(): void
    {
        $leases = Lease::all();
        $this->view('payments/form', ['payment' => null, 'leases' => $leases]);
    }

    public function store(): void
    {
        if (!Csrf::validate($_POST['csrf_token'] ?? null)) {
            Flash::set('error', 'Jeton CSRF invalide.');
            $this->redirect('/payments');
        }

        $validator = new Validator();
        $validator->required('lease_id', $_POST['lease_id'] ?? null, 'Bail');
        $validator->required('period', $_POST['period'] ?? null, 'Période');

        if (!$validator->passes()) {
            Flash::set('error', implode(' ', $validator->errors()));
            $this->redirect('/payments/create');
        }

        $rentAmount = (float) ($_POST['rent_amount'] ?? 0);
        $chargeAmount = (float) ($_POST['charge_amount'] ?? 0);
        $total = $rentAmount + $chargeAmount;

        $id = Payment::create([
            'lease_id' => (int) $_POST['lease_id'],
            'period' => $_POST['period'],
            'rent_amount' => $rentAmount,
            'charge_amount' => $chargeAmount,
            'total_amount' => $total,
            'payment_date' => $_POST['payment_date'] ?? date('Y-m-d'),
            'payment_method' => $_POST['payment_method'] ?? 'virement',
            'reference' => $_POST['reference'] ?? '',
        ]);
        AuditLog::create(Auth::user()['id'], 'create', 'payment', $id, $_POST);
        Flash::set('success', 'Paiement enregistré.');
        $this->redirect('/payments');
    }

    public function edit(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $payment = Payment::find($id);
        if (!$payment) {
            Flash::set('error', 'Paiement introuvable.');
            $this->redirect('/payments');
        }
        $leases = Lease::all();
        $this->view('payments/form', ['payment' => $payment, 'leases' => $leases]);
    }

    public function update(): void
    {
        if (!Csrf::validate($_POST['csrf_token'] ?? null)) {
            Flash::set('error', 'Jeton CSRF invalide.');
            $this->redirect('/payments');
        }
        $id = (int) ($_POST['id'] ?? 0);
        $rentAmount = (float) ($_POST['rent_amount'] ?? 0);
        $chargeAmount = (float) ($_POST['charge_amount'] ?? 0);
        $total = $rentAmount + $chargeAmount;
        Payment::update($id, [
            'lease_id' => (int) $_POST['lease_id'],
            'period' => $_POST['period'],
            'rent_amount' => $rentAmount,
            'charge_amount' => $chargeAmount,
            'total_amount' => $total,
            'payment_date' => $_POST['payment_date'] ?? date('Y-m-d'),
            'payment_method' => $_POST['payment_method'] ?? 'virement',
            'reference' => $_POST['reference'] ?? '',
        ]);
        AuditLog::create(Auth::user()['id'], 'update', 'payment', $id, $_POST);
        Flash::set('success', 'Paiement mis à jour.');
        $this->redirect('/payments');
    }

    public function delete(): void
    {
        if (!Csrf::validate($_POST['csrf_token'] ?? null)) {
            Flash::set('error', 'Jeton CSRF invalide.');
            $this->redirect('/payments');
        }
        $id = (int) ($_POST['id'] ?? 0);
        Payment::delete($id);
        AuditLog::create(Auth::user()['id'], 'delete', 'payment', $id, []);
        Flash::set('success', 'Paiement supprimé.');
        $this->redirect('/payments');
    }

    public function receipt(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $payment = Payment::findWithDetails($id);
        if (!$payment) {
            Flash::set('error', 'Paiement introuvable.');
            $this->redirect('/payments');
        }
        $settings = Setting::get();

        $html = $this->renderReceiptHtml($settings, $payment);
        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream('quittance-' . $payment['period'] . '.pdf');
    }

    private function renderReceiptHtml(array $settings, array $payment): string
    {
        $tenant = $payment['first_name'] . ' ' . $payment['last_name'];
        $period = $payment['period'];
        $total = number_format((float) $payment['total_amount'], 2, ',', ' ');
        $rent = number_format((float) $payment['rent_amount'], 2, ',', ' ');
        $charges = number_format((float) $payment['charge_amount'], 2, ',', ' ');
        return \"<style>body{font-family:Arial;font-size:12px;}h1{font-size:18px;}</style>\n            <h1>Quittance de loyer</h1>\n            <p><strong>Agence:</strong> {$settings['name']}</p>\n            <p><strong>Adresse:</strong> {$settings['address']}</p>\n            <hr>\n            <p><strong>Locataire:</strong> {$tenant}</p>\n            <p><strong>Appartement:</strong> {$payment['building_name']} - {$payment['apartment_number']}</p>\n            <p><strong>Période:</strong> {$period}</p>\n            <table width='100%' border='1' cellspacing='0' cellpadding='6'>\n                <tr><th align='left'>Désignation</th><th align='right'>Montant</th></tr>\n                <tr><td>Loyer</td><td align='right'>{$rent} €</td></tr>\n                <tr><td>Charges</td><td align='right'>{$charges} €</td></tr>\n                <tr><td><strong>Total</strong></td><td align='right'><strong>{$total} €</strong></td></tr>\n            </table>\n            <p>Fait le \" . date('d/m/Y') . \"</p>\n            <p>Signature</p>\";\n     }
}
