<?php

interface BoletoInterface {
    public function gerarCodigoBarras(): string;
    public function validar(): bool;
    public function renderizar(string $formato): string;
}

interface ComJurosInterface {
    public function aplicarJuros(float $taxa): void;
}

abstract class BoletoAbstrato implements BoletoInterface {
    protected float $valor;
    protected string $dataVencimento;

    public function __construct(float $valor, string $dataVencimento) {
        $this->valor = $valor;
        $this->dataVencimento = $dataVencimento;
    }

    public function getValor(): float {
        return $this->valor;
    }

    public function getDataVencimento(): string {
        return $this->dataVencimento;
    }

    public function renderizar(string $formato): string {
        if ($formato === 'html') {
            return $this->renderizarHtml();
        } elseif ($formato === 'pdf') {
            return $this->renderizarPdf();
        }
        throw new InvalidArgumentException("Formato não suportado");
    }

    abstract protected function renderizarHtml(): string;
    abstract protected function renderizarPdf(): string;

    public function validar(): bool {
        $hoje = new DateTime();
        $vencimento = new DateTime($this->dataVencimento);
        return $this->valor > 0 && $vencimento > $hoje;
    }
}

class BoletoBancoBrasil extends BoletoAbstrato {
    public function gerarCodigoBarras(): string {
        // transforma valor em string sem vírgula e ponto
        $valorSemPonto = str_replace('.', '', number_format($this->valor, 2, '.', ''));
        // bota a data para Ymd
        $data = (new DateTime($this->dataVencimento))->format('Ymd');
        // código 001 do BB
        return "001" . $valorSemPonto . $data;
    }

    protected function renderizarHtml(): string {
        $valorFormatado = number_format($this->valor, 2, ',', '.');
        $dataVencimentoFormatada = (new DateTime($this->dataVencimento))->format('d/m/Y');

        return <<<HTML
<div class="boleto">
    <div class="boleto-header">
        <div class="banco-nome">
            <span style="font-weight: bold; font-size: 1.2em;">Banco do Brasil</span>
        </div>
        <div class="banco-codigo">001-9</div>
        <div class="linha-digitavel">{$this->gerarCodigoBarras()}</div>
    </div>
    <div class="boleto-body">
        <div class="campo">
            <label>Data de Vencimento</label>
            <span>{$dataVencimentoFormatada}</span>
        </div>
        <div class="campo valor">
            <label>Valor do Documento</label>
            <span>R$ {$valorFormatado}</span>
        </div>
    </div>
</div>
HTML;
    }

    protected function renderizarPdf(): string {
        return "[PDF] Boleto BB - R$ {$this->valor} - Venc: {$this->dataVencimento}";
    }
}

class BoletoItau extends BoletoAbstrato implements ComJurosInterface {
    public function aplicarJuros(float $taxa): void {
        $juros = $this->valor * ($taxa / 100);
        $this->valor += $juros;
    }

    public function gerarCodigoBarras(): string {
        $valorSemPonto = str_replace('.', '', number_format($this->valor, 2, '.', ''));
        $data = (new DateTime($this->dataVencimento))->format('Ymd');
        // Código 341 do Itaú
        return "341" . $valorSemPonto . $data;
    }

    protected function renderizarHtml(): string {
        $valorFormatado = number_format($this->valor, 2, ',', '.');
        $dataVencimentoFormatada = (new DateTime($this->dataVencimento))->format('d/m/Y');

        return <<<HTML
<div class="boleto itau">
    <div class="boleto-header">
        <div class="banco-nome">
            <span style="font-weight: bold; font-size: 1.2em;">Itaú</span>
        </div>
        <div class="banco-codigo">341-7</div>
        <div class="linha-digitavel">{$this->gerarCodigoBarras()}</div>
    </div>
    <div class="boleto-body">
        <div class="campo">
            <label>Data de Vencimento</label>
            <span>{$dataVencimentoFormatada}</span>
        </div>
        <div class="campo valor">
            <label>Valor do Documento</label>
            <span>R$ {$valorFormatado}</span>
        </div>
    </div>
</div>
HTML;
    }

    protected function renderizarPdf(): string {
        return "[PDF] Boleto Itaú - R$ {$this->valor} - Venc: {$this->dataVencimento}";
    }
}

// --- Teste Banco do Brasil ---
$boletoBB = new BoletoBancoBrasil(15.50, "2025-06-30");

// --- Teste Itaú ---
$boletoItau = new BoletoItau(100.00, "2025-07-15");
$boletoItau->aplicarJuros(10); // Aplica 10% de juros

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Visualização de Boleto</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f0f2f5; padding: 20px; }
        .container { max-width: 800px; margin: auto; background-color: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        h1 { color: #333; }
        .info { margin-bottom: 20px; padding: 10px; border: 1px solid #ddd; border-radius: 4px; }
        .boleto { border: 1px solid #000; border-radius: 5px; margin-top: 20px; }
        .boleto-header { display: flex; align-items: center; padding: 10px; border-bottom: 1px dashed #000; }
        .banco-nome { padding-right: 10px; border-right: 2px solid #000; }
        .banco-codigo { font-size: 1.5em; font-weight: bold; padding: 0 10px; }
        .linha-digitavel { font-family: 'Courier New', Courier, monospace; font-size: 1.1em; letter-spacing: 2px; text-align: right; flex-grow: 1; }
        .boleto-body { padding: 10px; }
        .boleto.itau { border-color: #EC7000; } /* Corzinha do Itaú */
        .campo { margin-bottom: 10px; }
        .campo label { display: block; font-size: 0.8em; color: #555; }
        .campo span { font-size: 1.1em; font-weight: bold; }
        .campo.valor { text-align: right; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Teste de Geração de Boletos</h1>

        <h2>Boleto Banco do Brasil</h2>
        <div class="info">
            <strong>Valor:</strong> R$ <?php echo number_format($boletoBB->getValor(), 2, ',', '.'); ?><br>
            <strong>Validação:</strong> <?php echo $boletoBB->validar() ? "Válido" : "Inválido"; ?>
        </div>
        <?php echo $boletoBB->renderizar('html'); ?>

        <hr style="margin: 40px 0;">

        <h2>Boleto Itaú (com 10% de juros)</h2>
        <div class="info">
            <strong>Valor Atualizado:</strong> R$ <?php echo number_format($boletoItau->getValor(), 2, ',', '.'); ?>
        </div>
        <?php echo $boletoItau->renderizar('html'); ?>
    </div>
</body>
</html>
