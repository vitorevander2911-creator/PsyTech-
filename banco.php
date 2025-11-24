<?php
$user = 'root';
$pass = '';
$dbname = 'psytech';

try {
    // Conecta ao MySQL
    $pdo = new PDO("mysql:host=localhost", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Cria o banco de dados, se não existir
    $pdo->exec("CREATE DATABASE IF NOT EXISTS $dbname CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");
    $pdo->exec("USE $dbname");
    echo "Banco de dados '$dbname' criado e selecionado com sucesso!<br>";

    // Tabela unificada de usuários (pacientes e médicos)
    $sql = "
    CREATE TABLE IF NOT EXISTS usuarios (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nome VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL UNIQUE,
        senha VARCHAR(255) NOT NULL,
        telefone VARCHAR(20),
        tipo_usuario ENUM('paciente', 'medico') NOT NULL,
        data DATE NOT NULL,
        hora TIME NOT NULL,
        token_reset_senha VARCHAR(255),
        expira_reset DATETIME
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
    ";
    $pdo->exec($sql);
    echo "Tabela 'usuarios' criada com sucesso!<br>";

    // Tabela com dados adicionais apenas para médicos
    $sql = "
    CREATE TABLE IF NOT EXISTS dados_medico (
        id INT AUTO_INCREMENT PRIMARY KEY,
        usuario_id INT NOT NULL,
        abordagem VARCHAR(100) NOT NULL,
        especialidade VARCHAR(100) NOT NULL,
        registro_conselho VARCHAR(30) NOT NULL,
        FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
    ";
    $pdo->exec($sql);
    echo "Tabela 'dados_medico' criada com sucesso!<br>";

    //  tabela login 
    $sql = "
    CREATE TABLE IF NOT EXISTS login (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nome VARCHAR(100) NOT NULL,
        gmail VARCHAR(100) NOT NULL UNIQUE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
    ";
    $pdo->exec($sql);
    echo "Tabela 'login' criada com sucesso!<br>";

    // Tabela de consultas
    $sql = "
    CREATE TABLE IF NOT EXISTS consultas (
        id INT AUTO_INCREMENT PRIMARY KEY,
        medico_id INT NOT NULL,
        paciente_id INT NOT NULL,
        data_consulta DATE NOT NULL,
        hora_consulta TIME NOT NULL,
        status ENUM('pendente','confirmada','concluida','cancelada') DEFAULT 'pendente',
        observacoes TEXT,
        FOREIGN KEY (medico_id) REFERENCES usuarios(id) ON DELETE CASCADE,
        FOREIGN KEY (paciente_id) REFERENCES usuarios(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
    ";
    $pdo->exec($sql);
    echo "Tabela 'consultas' criada com sucesso!<br>";

    // Tabela de configurações vinculada ao usuário
    $sql = "
    CREATE TABLE IF NOT EXISTS configuracoes_usuario (
        id INT AUTO_INCREMENT PRIMARY KEY,
        usuario_id INT NOT NULL,
        modo_escuro BOOLEAN DEFAULT FALSE,
        notificacoes BOOLEAN DEFAULT TRUE,
        widgets_ativos BOOLEAN DEFAULT TRUE,
        idioma VARCHAR(20) DEFAULT 'pt-BR',
        FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
    ";
    $pdo->exec($sql);
    echo "Tabela 'configuracoes_usuario' criada com sucesso!<br>";

    // Tabela de suporte
    $sql = "
    CREATE TABLE IF NOT EXISTS suporte (
        id INT AUTO_INCREMENT PRIMARY KEY,
        usuario_id INT NOT NULL,
        mensagem TEXT NOT NULL,
        status ENUM('aberto','em andamento','resolvido','fechado') DEFAULT 'aberto',
        data DATETIME NOT NULL,
        FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
    ";
    $pdo->exec($sql);
    echo "Tabela 'suporte' criada com sucesso!<br>";

    // Tabela de termos de serviço / política de privacidade
    $sql = "
    CREATE TABLE IF NOT EXISTS aceite_termos (
        id INT AUTO_INCREMENT PRIMARY KEY,
        usuario_id INT NOT NULL,
        versao VARCHAR(20) NOT NULL,
        data_aceite DATETIME NOT NULL,
        FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
    ";
    $pdo->exec($sql);
    echo "Tabela 'aceite_termos' criada com sucesso!<br>";

    // Tabela de feedback
    $sql = "
    CREATE TABLE IF NOT EXISTS feedback (
        id INT AUTO_INCREMENT PRIMARY KEY,
        usuario_id INT NOT NULL,
        comentario TEXT NOT NULL,
        nota INT CHECK(nota BETWEEN 1 AND 5),
        data DATETIME NOT NULL,
        FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
    ";
    $pdo->exec($sql);
    echo "Tabela 'feedback' criada com sucesso!<br>";

    // Tabela de ajuda/FAQ
    $sql = "
    CREATE TABLE IF NOT EXISTS ajuda (
        id INT AUTO_INCREMENT PRIMARY KEY,
        pergunta TEXT NOT NULL,
        resposta TEXT NOT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
    ";
    $pdo->exec($sql);
    echo "Tabela 'ajuda' criada com sucesso!<br>";

    // Tabela de logs de atividade
    $sql = "
    CREATE TABLE IF NOT EXISTS logs (
        id INT AUTO_INCREMENT PRIMARY KEY,
        usuario_id INT NOT NULL,
        acao VARCHAR(255) NOT NULL,
        data DATE NOT NULL,
        hora TIME NOT NULL,
        FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
    ";
    $pdo->exec($sql);
    echo "Tabela 'logs' criada com sucesso!<br>";

} catch (PDOException $e) {
    echo "Erro: " . $e->getMessage();
}
?>





