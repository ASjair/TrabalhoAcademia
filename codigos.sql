INSERT INTO plano (nome, valor, duracao, descricao)
VALUES
('Básico', 59.90, 30, 'Acesso à musculação e equipamentos da academia.'),
('Intermediário', 89.90, 30, 'Acesso à musculação e aulas de esportes.'),
('Premium', 129.90, 30, 'Acesso completo à academia, musculação e todas as modalidades esportivas.');

INSERT INTO usuario (idplano, nome, email, senha, foto, telefone) VALUES
(1, 'João Pedro', 'joao@gmail.com', '123456', 'joao.jpg', '62999991111'),
(2, 'Maria Eduarda', 'maria@gmail.com', '123456', 'maria.jpg', '62999992222'),
(1, 'Gabriel Souza', 'gabriel@gmail.com', '123456', 'gabriel.jpg', '62999993333'),
(3, 'Ana Clara', 'ana@gmail.com', '123456', 'ana.jpg', '62999994444');

INSERT INTO instrutor (nome, especialidade, telefone, senha) VALUES
('Carlos Henrique', 'Musculação e Pilates', '62999991111', '123456'),
('Marcos Vinicius', 'Futsal e Basquete', '62999992222', '123456'),
('Pedro Augusto', 'Natação e Boxe', '62999993333', '123456'),
('Lucas Gabriel', 'Vôlei e Yoga', '62999994444', '123456');

INSERT INTO esporte (nome, descricao, idinstrutor) VALUES
('Musculação', 'Exercícios de força realizados com pesos e equipamentos.', 1),
('Natação', 'Atividade física realizada na água.', 3),
('Futsal', 'Esporte coletivo disputado entre duas equipes de cinco jogadores.', 2),
('Basquete', 'Esporte coletivo em que os jogadores tentam acertar a bola na cesta.', 2),
('Vôlei', 'Esporte coletivo em que duas equipes disputam pontos sobre uma rede.', 4),
('Boxe', 'Modalidade esportiva de combate que utiliza golpes com os punhos.', 3),
('Pilates', 'Atividade que trabalha postura, flexibilidade e equilíbrio.', 1),
('Yoga', 'Prática que combina posturas, respiração e concentração.', 4);