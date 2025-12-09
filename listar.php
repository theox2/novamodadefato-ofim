<?php
/**
 * api/produtos/listar.php - Listar Produtos COM IMAGENS
 */

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

require_once '../../config.php';

try {
    // Parâmetros de filtro
    $categoria = $_GET['categoria'] ?? null;
    $busca = $_GET['busca'] ?? null;
    $limit = $_GET['limit'] ?? 100;
    $offset = $_GET['offset'] ?? 0;
    
    // Query base
    $sql = "
        SELECT 
            p.id,
            p.nome,
            p.slug,
            p.descricao,
            p.preco,
            p.preco_antigo,
            p.estoque,
            p.imagem_principal,
            p.ativo,
            p.destaque,
            c.id as categoria_id,
            c.nome as categoria_nome,
            c.slug as categoria_slug
        FROM produtos p
        LEFT JOIN categorias c ON p.categoria_id = c.id
        WHERE p.ativo = 1
    ";
    
    $params = [];
    
    // Filtrar por categoria
    if ($categoria) {
        $sql .= " AND (c.slug = ? OR c.id = ?)";
        $params[] = $categoria;
        $params[] = $categoria;
    }
    
    // Busca por nome
    if ($busca) {
        $sql .= " AND p.nome LIKE ?";
        $params[] = "%{$busca}%";
    }
    
    // Ordenação e limite
    $sql .= " ORDER BY p.destaque DESC, p.id DESC LIMIT ? OFFSET ?";
    $params[] = (int)$limit;
    $params[] = (int)$offset;
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $produtos = $stmt->fetchAll();
    
    // Formatar dados
    $resultado = [];
    foreach ($produtos as $p) {
        $resultado[] = [
            'id' => (int)$p['id'],
            'nome' => $p['nome'],
            'slug' => $p['slug'],
            'descricao' => $p['descricao'],
            'preco' => (float)$p['preco'],
            'preco_antigo' => $p['preco_antigo'] ? (float)$p['preco_antigo'] : null,
            'estoque' => (int)$p['estoque'],
            'imagem_principal' => $p['imagem_principal'],
            'ativo' => (bool)$p['ativo'],
            'destaque' => (bool)$p['destaque'],
            'categoria_id' => (int)$p['categoria_id'],
            'categoria_nome' => $p['categoria_nome'],
            'categoria_slug' => $p['categoria_slug']
        ];
    }
    
    echo json_encode([
        'success' => true,
        'data' => $resultado,
        'total' => count($resultado)
    ], JSON_UNESCAPED_UNICODE);
    
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Erro ao listar produtos',
        'error' => $e->getMessage()
    ]);
}
?>