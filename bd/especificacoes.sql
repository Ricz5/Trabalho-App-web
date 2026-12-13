-- Portas, ar condicionado, consumo e potência dos 6 carros iniciais.
-- Só preenche carros que ainda não as têm, por isso não apaga o que for alterado no painel.
UPDATE carros SET portas = 5, ar_condicionado = 'Manual', consumo = '5,3 L/100 km', potencia = 90 WHERE id = 1 AND ar_condicionado = '';
UPDATE carros SET portas = 5, ar_condicionado = 'Automático bi-zona', consumo = '5,0 L/100 km', potencia = 130 WHERE id = 2 AND ar_condicionado = '';
UPDATE carros SET portas = 5, ar_condicionado = 'Automático bi-zona', consumo = '6,2 L/100 km', potencia = 136 WHERE id = 3 AND ar_condicionado = '';
UPDATE carros SET portas = 3, ar_condicionado = 'Manual', consumo = '4,9 L/100 km', potencia = 70 WHERE id = 4 AND ar_condicionado = '';
UPDATE carros SET portas = 4, ar_condicionado = 'Manual', consumo = '7,5 L/100 km', potencia = 136 WHERE id = 5 AND ar_condicionado = '';
UPDATE carros SET portas = 5, ar_condicionado = 'Automático bi-zona', consumo = '5,8 L/100 km', potencia = 140 WHERE id = 6 AND ar_condicionado = '';
