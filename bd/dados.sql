-- Dados iniciais: os 6 carros da frota, os seus locais e 4 avaliações de exemplo (fictícias)
INSERT INTO carros (id, nome, categoria, preco, imagem, descricao, combustivel, caixa, lugares, malas) VALUES
(1, 'Renault Clio', 'Citadino', 29, 'img/renault_clio.jpg',
    'Económico, ágil e perfeito para viagens pela cidade ou escapadelas de fim de semana.',
    'Gasolina', 'Manual (5 vel.)', 5, 2),
(2, 'Peugeot 3008', 'SUV', 45, 'img/peugeut3008.jpg',
    'SUV espaçoso e confortável, ideal para viagens em família e estradas longas.',
    'Gasóleo', 'Automática (8 vel.)', 5, 4),
(3, 'BMW Série 1', 'Compacto', 50, 'img/bmw_serie1.jpg',
    'Compacto premium, com condução desportiva e acabamentos de qualidade.',
    'Gasolina', 'Automática (7 vel.)', 5, 2),
(4, 'Fiat 500', 'Citadino', 25, 'img/fiat500.jpg',
    'Pequeno, simpático e fácil de estacionar. Perfeito para a cidade.',
    'Híbrido (gasolina)', 'Manual (6 vel.)', 4, 1),
(5, 'Ford Tourneo', 'Carrinha', 55, 'img/ford-tourneo_custom-eu-Column_Card_Titanium_X-3x2-1000x667.webp',
    'Carrinha de 9 lugares para grupos grandes e muita bagagem.',
    'Gasóleo', 'Manual (6 vel.)', 9, 6),
(6, 'Nissan Qashqai', 'SUV', 48, 'img/nissan_qashqai.jpg',
    'SUV versátil e económico, com muito espaço para a bagagem.',
    'Híbrido (gasolina)', 'Automática (CVT)', 5, 3);

-- Locais de cada carro (1 = Lisboa, 2 = Porto, 3 = Coimbra)
INSERT INTO carro_local (carro_id, local_id) VALUES
(1, 1), (1, 2), (1, 3), (2, 1), (2, 2), (3, 1), (3, 3), (4, 1), (4, 2), (4, 3), (5, 2), (5, 3), (6, 1), (6, 2), (6, 3);

INSERT INTO avaliacoes (carro_id, utilizador_id, nome, estrelas, comentario, data) VALUES
(1, NULL, 'Marta Sousa', 5, 'Levantei o carro em poucos minutos e o preço foi exatamente o que estava no site. Recomendo.', '2026-11-14'),
(1, NULL, 'João Pereira', 5, 'Sem taxas surpresa ao balcão e com quilómetros ilimitados. Fiz a viagem toda sem preocupações.', '2026-11-09'),
(1, NULL, 'Ana Ribeiro', 4, 'Reserva simples e carro em bom estado. Só o horário da estação podia ser mais alargado.', '2026-10-28'),
(1, NULL, 'Carlos Matos', 5, 'Cancelei a reserva três dias antes da viagem e não paguei nada, tal como estava prometido.', '2026-10-15');
