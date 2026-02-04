<?php

namespace App\Jobs;

use App\Models\Booking;
use App\Services\PaymentService;
use App\Services\GdsService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ProcessPaymentJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $timeout = 120; // 2 minutes
    public $tries = 3;

    public function __construct(
        private Booking $booking,
        private array $paymentData
    ) {}

    public function handle(PaymentService $paymentService, GdsService $gdsService): void
    {
        Log::info('Processing payment job started', [
            'booking_id' => $this->booking->id,
            'reference' => $this->booking->reference
        ]);

        try {
            // 1. Traiter le paiement
            $paymentResult = $paymentService->processPayment($this->booking, $this->paymentData);

            if (!$paymentResult['success']) {
                Log::error('Payment processing failed', [
                    'booking_id' => $this->booking->id,
                    'error' => $paymentResult['error']
                ]);
                
                $this->fail(new \Exception('Payment processing failed: ' . $paymentResult['error']));
                return;
            }

            // 2. Émettre la réservation dans le GDS
            $gdsResult = $gdsService->createBooking($this->booking);

            if (!$gdsResult['success']) {
                Log::error('GDS booking failed', [
                    'booking_id' => $this->booking->id,
                    'error' => $gdsResult['error']
                ]);
                
                // Le paiement a réussi mais le GDS a échoué
                // On pourrait déclencher un remboursement automatique ici
                $this->fail(new \Exception('GDS booking failed: ' . $gdsResult['error']));
                return;
            }

            // 3. Émettre le ticket
            $ticketResult = $gdsService->issueTicket($this->booking);

            if (!$ticketResult['success']) {
                Log::warning('Ticket issuance failed', [
                    'booking_id' => $this->booking->id,
                    'error' => $ticketResult['error']
                ]);
                
                // Le ticket peut être émis plus tard, ce n'est pas critique
            }

            Log::info('Payment job completed successfully', [
                'booking_id' => $this->booking->id,
                'pnr' => $this->booking->fresh()->pnr,
                'ticket_number' => $this->booking->fresh()->ticket_number
            ]);

        } catch (\Exception $e) {
            Log::error('Payment job failed', [
                'booking_id' => $this->booking->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            $this->fail($e);
        }
    }

    public function failed(\Throwable $exception): void
    {
        Log::error('Payment job failed permanently', [
            'booking_id' => $this->booking->id,
            'error' => $exception->getMessage()
        ]);

        // Notifier l'agence et le client de l'échec
        // Envoyer un email, SMS, etc.
    }
} 