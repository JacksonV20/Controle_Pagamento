CREATE DATABASE IF NOT EXISTS controle_pagam CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE controle_pagam;

CREATE TABLE tb_pessoa_tipo (
    pessoa_tipo_id INT(10) AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(200) NOT NULL,
    descricao VARCHAR(100)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO tb_pessoa_tipo VALUES (1, 'RH', 'Cadastra colaboradores'), (2, 'Financeiro', 'Valida cálculos'), (3, 'Gestor', 'Aprova lançamentos'), (4, 'Colaborador', 'Consulta dados');

CREATE TABLE tb_usuarios (
    usuario_id INT(10) AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(200) NOT NULL,
    login VARCHAR(50) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    pessoa_tipo_id INT(10),
    atualizado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    atualizado_por INT(10),
    FOREIGN KEY (pessoa_tipo_id) REFERENCES tb_pessoa_tipo(pessoa_tipo_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO tb_usuarios VALUES (1, 'Admin RH', 'rh_admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, NOW(), NULL), (2, 'Admin Financeiro', 'financeiro_admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 2, NOW(), NULL), (3, 'Admin Gestor', 'gestor_admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 3, NOW(), NULL), (4, 'João Silva', 'joao', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 4, NOW(), NULL);

CREATE TABLE tb_pessoas (
    pessoa_id INT(11) AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(200) NOT NULL,
    cpf VARCHAR(14) NOT NULL UNIQUE,
    data_admissao DATE,
    cargo VARCHAR(100),
    salario DECIMAL(10,2),
    atualizado_por INT(10),
    atualizado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (atualizado_por) REFERENCES tb_usuarios(usuario_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE tb_tipo_titulo (
    tipo_titulo_id INT(11) AUTO_INCREMENT PRIMARY KEY,
    descricao VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO tb_tipo_titulo (descricao) VALUES ('Salário'),('Hora Extra'),('Comissão'),('13º'),('Férias'),('Vale Transporte'),('Vale Refeição'),('Plano Saúde'),('INSS');

CREATE TABLE tb_contas_pagar (
    conta_pagar_id INT(11) AUTO_INCREMENT PRIMARY KEY,
    funcionario_id INT(11),
    valor DECIMAL(10,2),
    data_vencimento DATE,
    data_pagamento DATE,
    status VARCHAR(20) DEFAULT 'Pendente',
    tipo_titulo_id INT(11),
    atualizado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (funcionario_id) REFERENCES tb_pessoas(pessoa_id) ON DELETE CASCADE,
    FOREIGN KEY (tipo_titulo_id) REFERENCES tb_tipo_titulo(tipo_titulo_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE tb_eventos (
    evento_id INT(11) AUTO_INCREMENT PRIMARY KEY,
    colaborador_id INT(11),
    tipo_evento VARCHAR(50),
    descricao TEXT,
    valor DECIMAL(10,2),
    data_evento DATE,
    status VARCHAR(20) DEFAULT 'Pendente',
    aprovado_por INT(10),
    atualizado_por INT(10),
    atualizado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (colaborador_id) REFERENCES tb_pessoas(pessoa_id) ON DELETE CASCADE,
    FOREIGN KEY (atualizado_por) REFERENCES tb_usuarios(usuario_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE tb_contracheques (
    contracheque_id INT(11) AUTO_INCREMENT PRIMARY KEY,
    colaborador_id INT(11),
    mes_referencia VARCHAR(7),
    salario_bruto DECIMAL(10,2),
    total_proventos DECIMAL(10,2),
    total_descontos DECIMAL(10,2),
    salario_liquido DECIMAL(10,2),
    atualizado_por INT(10),
    atualizado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (colaborador_id) REFERENCES tb_pessoas(pessoa_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

SELECT 'Banco criado!' as Mensagem;
