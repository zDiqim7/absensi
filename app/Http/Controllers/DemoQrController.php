<?php

namespace App\Http\Controllers;

use App\Http\Requests\CustomQrRequest;
use App\Services\CardService;
use App\Services\QrCodeService;
use Illuminate\View\View;

class DemoQrController extends Controller
{
    public function __construct(
        private readonly CardService $cards,
        private readonly QrCodeService $qrCodes,
    ) {}

    public function index(): View
    {
        $items = $this->cards->forDemo()->map(fn ($card) => [
            'card' => $card,
            'svg' => $this->qrCodes->generateInlineSvg($card->card_identifier),
        ]);

        return view('demo.qr-codes', ['items' => $items]);
    }

    public function custom(CustomQrRequest $request): View
    {
        $value = $request->validated('value');

        return view('demo.qr-custom', [
            'value' => $value,
            'svg' => $this->qrCodes->generateInlineSvg($value),
        ]);
    }
}
