<?php

namespace JathoSystems\Ui\View;

use Illuminate\Support\ViewErrorBag;
use Illuminate\View\ComponentAttributeBag;
use Livewire\Component;

/**
 * The name, error state and aria ids that every form control shares with its <x-ui::field>.
 */
final class FieldState
{
    public readonly ?string $name;

    public readonly bool $hasError;

    public readonly ?string $id;

    public readonly ?string $helpId;

    public readonly ?string $errorId;

    public readonly ?string $describedBy;

    public function __construct(
        ComponentAttributeBag $attributes,
        ViewErrorBag $errors,
        ?string $name,
        mixed $label,
        mixed $help,
        ?Component $livewire,
    ) {
        $this->name = $name ?? ($attributes->wire('model')->value() ?: null);
        $this->hasError = $this->name && $errors->has($this->name);

        $key = $attributes->get('id') ?? $this->name ?? $label;
        $this->id = $key ? 'ui-field-'.md5($key.'|'.$livewire?->getId()) : null;
        $this->helpId = $this->id && $help ? "{$this->id}-help" : null;
        $this->errorId = $this->id ? "{$this->id}-error" : null;
        $this->describedBy = trim($this->helpId.' '.($this->hasError ? $this->errorId : '')) ?: null;
    }

    /**
     * @return array{aria-invalid: ?string, aria-describedby: ?string}
     */
    public function aria(): array
    {
        return [
            'aria-invalid' => $this->hasError ? 'true' : null,
            'aria-describedby' => $this->describedBy,
        ];
    }
}
