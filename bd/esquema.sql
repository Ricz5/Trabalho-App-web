CREATE TABLE IF NOT EXISTS utilizadores (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nome TEXT NOT NULL,
    email TEXT NOT NULL UNIQUE,
    password TEXT NOT NULL,                       -- guarda o password_hash(), nunca a palavra-passe
    criado_em TEXT DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS carros (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nome TEXT NOT NULL,
    categoria TEXT NOT NULL,                      -- Citadino, Compacto, SUV ou Carrinha
    preco REAL NOT NULL,                          -- €/dia na época baixa (a época alta é +10%)
    imagem TEXT NOT NULL,                         -- caminho a partir da raiz, ex.: img/renault_clio.jpg
    descricao TEXT NOT NULL DEFAULT '',
    combustivel TEXT NOT NULL DEFAULT '',
    caixa TEXT NOT NULL DEFAULT '',
    lugares INTEGER NOT NULL DEFAULT 5,
    malas INTEGER NOT NULL DEFAULT 2,
    portas INTEGER NOT NULL DEFAULT 5,
    ar_condicionado TEXT NOT NULL DEFAULT '',     -- ex.: "Automático bi-zona"
    consumo TEXT NOT NULL DEFAULT '',             -- ex.: "5,3 L/100 km"
    potencia INTEGER NOT NULL DEFAULT 0           -- cv
);

CREATE TABLE IF NOT EXISTS locais (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nome TEXT NOT NULL UNIQUE,                    -- ex.: "Lisboa - Aeroporto"
    morada TEXT NOT NULL,
    horario TEXT NOT NULL
);

-- Em que locais se pode levantar cada carro (um carro tem vários locais, um local tem vários carros)
CREATE TABLE IF NOT EXISTS carro_local (
    carro_id INTEGER NOT NULL REFERENCES carros(id) ON DELETE CASCADE,   -- apagar o carro apaga as suas ligações
    local_id INTEGER NOT NULL REFERENCES locais(id),
    PRIMARY KEY (carro_id, local_id)
);

CREATE TABLE IF NOT EXISTS reservas (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    utilizador_id INTEGER NOT NULL REFERENCES utilizadores(id),   -- quem fez a reserva
    carro_id INTEGER NOT NULL REFERENCES carros(id),
    carro TEXT NOT NULL,                          -- nome do carro no momento da reserva
    local TEXT NOT NULL DEFAULT '',               -- nome do local de levantamento no momento da reserva
    levantamento TEXT NOT NULL,                   -- AAAA-MM-DD
    devolucao TEXT NOT NULL,
    dias INTEGER NOT NULL,
    extras TEXT NOT NULL DEFAULT '',              -- ex.: "Cadeirinha, GPS"
    total REAL NOT NULL,
    estado TEXT NOT NULL DEFAULT 'paga',          -- "paga" ou "cancelada"
    criada_em TEXT DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS avaliacoes (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    carro_id INTEGER NOT NULL REFERENCES carros(id),
    utilizador_id INTEGER REFERENCES utilizadores(id),          -- NULL nas avaliações de exemplo
    nome TEXT NOT NULL,                           -- nome de quem avaliou
    estrelas INTEGER NOT NULL,                    -- 1 a 5
    comentario TEXT NOT NULL,
    data TEXT NOT NULL DEFAULT (date('now'))      -- AAAA-MM-DD
);

CREATE TABLE IF NOT EXISTS mensagens (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nome TEXT NOT NULL,
    email TEXT NOT NULL,
    mensagem TEXT NOT NULL,
    enviada_em TEXT DEFAULT CURRENT_TIMESTAMP
);
