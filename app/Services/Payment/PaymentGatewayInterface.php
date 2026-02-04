<?php

namespace App\Services\Payment;

interface PaymentGatewayInterface
{
    /**
     * Traiter un paiement
     */
    public function processPayment(array $paymentData): array;

    /**
     * Rembourser un paiement
     */
    public function refundPayment(string $transactionId, float $amount): array;

    /**
     * Vérifier le statut d'un paiement
     */
    public function checkPaymentStatus(string $transactionId): array;

    /**
     * Obtenir les méthodes de paiement supportées
     */
    public function getSupportedMethods(): array;

    /**
     * Vérifier si la passerelle est disponible
     */
    public function isAvailable(): bool;

    /**
     * Obtenir le nom de la passerelle
     */
    public function getName(): string;

    /**
     * Obtenir l'icône de la passerelle
     */
    public function getIcon(): string;
} 