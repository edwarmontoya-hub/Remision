<?php
require_once __DIR__ . '/../Utils/Logger.php';

class Validator
{
    private array $errors = [];
    private array $data = [];

    public function __construct(array $data = [])
    {
        $this->data = $data;
    }

    public function setData(array $data): self
    {
        $this->data = $data;
        return $this;
    }

    public function required(array $fields): self
    {
        foreach ($fields as $field) {
            if (!isset($this->data[$field]) || trim((string)$this->data[$field]) === '') {
                $this->errors[$field][] = "El campo {$field} es requerido";
            }
        }
        return $this;
    }

    public function email(string $field): self
    {
        if (isset($this->data[$field]) && $this->data[$field] !== '') {
            if (!filter_var($this->data[$field], FILTER_VALIDATE_EMAIL)) {
                $this->errors[$field][] = "El campo {$field} debe ser un email válido";
            }
        }
        return $this;
    }

    public function numeric(string $field, ?int $min = null, ?int $max = null): self
    {
        if (isset($this->data[$field]) && $this->data[$field] !== '') {
            if (!is_numeric($this->data[$field])) {
                $this->errors[$field][] = "El campo {$field} debe ser numérico";
            } else {
                $value = (float)$this->data[$field];
                if ($min !== null && $value < $min) {
                    $this->errors[$field][] = "El campo {$field} debe ser mayor o igual a {$min}";
                }
                if ($max !== null && $value > $max) {
                    $this->errors[$field][] = "El campo {$field} debe ser menor o igual a {$max}";
                }
            }
        }
        return $this;
    }

    public function minLength(string $field, int $length): self
    {
        if (isset($this->data[$field]) && strlen($this->data[$field]) < $length) {
            $this->errors[$field][] = "El campo {$field} debe tener al menos {$length} caracteres";
        }
        return $this;
    }

    public function maxLength(string $field, int $length): self
    {
        if (isset($this->data[$field]) && strlen($this->data[$field]) > $length) {
            $this->errors[$field][] = "El campo {$field} no debe exceder {$length} caracteres";
        }
        return $this;
    }

    public function date(string $field, string $format = 'Y-m-d'): self
    {
        if (isset($this->data[$field]) && $this->data[$field] !== '') {
            $d = DateTime::createFromFormat($format, $this->data[$field]);
            if (!($d && $d->format($format) === $this->data[$field])) {
                $this->errors[$field][] = "El campo {$field} debe ser una fecha válida ({$format})";
            }
        }
        return $this;
    }

    public function in(string $field, array $values): self
    {
        if (isset($this->data[$field]) && !in_array($this->data[$field], $values)) {
            $this->errors[$field][] = "El campo {$field} debe ser uno de: " . implode(', ', $values);
        }
        return $this;
    }

    public function custom(string $field, callable $callback, string $message = 'Validación fallida'): self
    {
        if (isset($this->data[$field]) && !$callback($this->data[$field], $this->data)) {
            $this->errors[$field][] = $message;
        }
        return $this;
    }

    public function isValid(): bool
    {
        return empty($this->errors);
    }

    public function getErrors(): array
    {
        return $this->errors;
    }

    public function getFirstError(): ?string
    {
        foreach ($this->errors as $fieldErrors) {
            return $fieldErrors[0];
        }
        return null;
    }

    public function getErrorsFlat(): array
    {
        $flat = [];
        foreach ($this->errors as $field => $fieldErrors) {
            foreach ($fieldErrors as $error) {
                $flat[] = $error;
            }
        }
        return $flat;
    }

    public static function validate(array $data, array $rules): array
    {
        $validator = new self($data);
        
        foreach ($rules as $field => $ruleSet) {
            $rulesArray = is_string($ruleSet) ? explode('|', $ruleSet) : $ruleSet;
            
            foreach ($rulesArray as $rule) {
                if (is_string($rule)) {
                    $parts = explode(':', $rule);
                    $ruleName = $parts[0];
                    $ruleParams = isset($parts[1]) ? explode(',', $parts[1]) : [];

                    switch ($ruleName) {
                        case 'required':
                            $validator->required([$field]);
                            break;
                        case 'email':
                            $validator->email($field);
                            break;
                        case 'numeric':
                            $min = isset($ruleParams[0]) ? (int)$ruleParams[0] : null;
                            $max = isset($ruleParams[1]) ? (int)$ruleParams[1] : null;
                            $validator->numeric($field, $min, $max);
                            break;
                        case 'min':
                            $validator->minLength($field, (int)$ruleParams[0]);
                            break;
                        case 'max':
                            $validator->maxLength($field, (int)$ruleParams[0]);
                            break;
                        case 'date':
                            $format = $ruleParams[0] ?? 'Y-m-d';
                            $validator->date($field, $format);
                            break;
                        case 'in':
                            $validator->in($field, $ruleParams);
                            break;
                    }
                }
            }
        }

        return [
            'valid' => $validator->isValid(),
            'errors' => $validator->getErrors()
        ];
    }
}
