<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Página de Destino - Pedido e Carrinho</title>
    <style>
        body { font-family: sans-serif; margin: 20px; }
        #dados-recebidos, .cart {
            background-color: #f4f4f4; padding: 20px; border-radius: 8px;
            max-width: 500px; margin: 20px auto;
        }
        h2 { color: #007bff; }
        p { margin: 5px 0; }
        h1 { margin: 5px 0; text-align: center; color: red; }
        .cart-summary {
            margin-top: 20px; padding: 10px; background: #fff;
            border-radius: 5px; box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        .total-price {
            display: flex; justify-content: space-between;
            font-size: 18px; font-weight: bold;
        }
        .cart-item { display: flex; justify-content: space-between; border-bottom: 1px solid #eee; padding: 8px 0; }
    </style>
</head>
<body>

<h1>Pedido Recebido</h1>

<?php
// Verifica se o formulário foi enviado via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Dados do cliente
    $nome = htmlspecialchars($_POST['nome']);
    $email = htmlspecialchars($_POST['email']);
    
    // Processar os itens do carrinho
    $carrinho = [];
    $total = 0;
    
    if (isset($_POST['item']) && is_array($_POST['item'])) {
        foreach ($_POST['item'] as $item_str) {
            // Divide a string "nome|preço|quantidade"
            list($nome_item, $preco, $quantidade) = explode('|', $item_str);
            $preco = floatval($preco);
            $quantidade = intval($quantidade);
            $subtotal = $preco * $quantidade;
            $total += $subtotal;
            
            // Adiciona ao array do carrinho
            $carrinho[] = [
                'nome' => $nome_item,
                'preco' => $preco,
                'quantidade' => $quantidade,
                'subtotal' => $subtotal
            ];
        }
    }
?>

    <div id="dados-recebidos">
        <h2>Dados do Cliente</h2>
        <p><strong>Nome:</strong> <?php echo $nome; ?></p>
        <p><strong>Email:</strong> <?php echo $email; ?></p>
    </div>

    <section class="cart">
        <h2>Seu Carrinho</h2>
        <div class="cart-items">
            <?php if (empty($carrinho)): ?>
                <p>Nenhum item no carrinho.</p>
            <?php else: ?>
                <?php foreach ($carrinho as $item): ?>
                    <div class="cart-item">
                        <span><?php echo $item['nome']; ?></span>
                        <span>Qtd: <?php echo $item['quantidade']; ?></span>
                        <span>R$ <?php echo number_format($item['subtotal'], 2, ',', '.'); ?></span>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <div class="cart-summary">
            <div class="total-price">
                <span>Total:</span>
                <span id="cart-total">R$ <?php echo number_format($total, 2, ',', '.'); ?></span>
            </div>
        </div>
    </section>

<?php
} else {
    // Caso a página seja acessada diretamente sem um POST
    echo "<p style='text-align: center; color: red;'>Nenhum dado de pedido foi recebido.</p>";
}
?>

</body>
</html>