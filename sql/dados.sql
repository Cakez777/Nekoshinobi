-- Dados de exemplo (execute depois do schema.sql)
USE nekoshinobi;

INSERT INTO cursos (nome, descricao, mestre, nivel_perigo, vagas) VALUES
('Furtividade Felina',        'Andar em silêncio sobre telhas, móveis e teclados sem derrubar nada.', 'Mestra Pelo-de-Sombra', 1, 12),
('Caça Avançada de Laser',    'Rastreamento e captura de pontos vermelhos em movimento.',            'Mestre Bigode-Rápido',  2, 10),
('Escalada de Cortinas',      'Técnicas verticais para tecido, madeira e sofá.',                     'Mestre Garra-de-Seda',  3, 8),
('Defesa Contra Aspiradores', 'Sobrevivência e contra-ataque diante de ruídos assustadores.',        'Mestra Rabo-de-Aço',    4, 6),
('Infiltração em Cozinhas',   'Acesso discreto a despensas protegidas e sachês de ração.',           'Mestre Sombra-da-Lua',  5, 5);

INSERT INTO gatos (nome, email, vidas_restantes, faixa, status, curso_id, data_matricula) VALUES
('Mochi',       'mochi@nekoshinobi.edu',     9, 'branca',  'ativo',      1, '2026-02-10'),
('Sasuke Gato', 'sasuke@nekoshinobi.edu',    7, 'amarela', 'ativo',      1, '2026-02-11'),
('Naruto Miau', 'naruto@nekoshinobi.edu',    9, 'verde',   'em_missao',  2, '2026-02-12'),
('Tigrinho',    'tigrinho@nekoshinobi.edu',  5, 'roxa',    'ativo',      4, '2026-03-01'),
('Sombra',      'sombra@nekoshinobi.edu',    3, 'preta',   'ativo',      5, '2026-03-02'),
('Luna',        'luna@nekoshinobi.edu',      8, 'branca',  'ativo',      2, '2026-03-15'),
('Bolinha',     'bolinha@nekoshinobi.edu',   9, 'amarela', 'ativo',      3, '2026-03-20'),
('Frajola',     'frajola@nekoshinobi.edu',   2, 'preta',   'aposentado', 5, '2025-08-01'),
('Garfield',    'garfield@nekoshinobi.edu',  9, 'branca',  'ativo',      1, '2026-04-02'),
('Felix',       'felix@nekoshinobi.edu',     6, 'verde',   'ativo',      2, '2026-04-10'),
('Mimi',        'mimi@nekoshinobi.edu',      9, 'branca',  'ativo',      1, '2026-04-18'),
('Simba',       'simba@nekoshinobi.edu',     4, 'roxa',    'em_missao',  4, '2026-05-05'),
('Kuro',        'kuro@nekoshinobi.edu',      8, 'amarela', 'ativo',      3, '2026-05-09'),
('Cleo',        'cleo@nekoshinobi.edu',      9, 'verde',   'ativo',      3, '2026-05-21'),
('Pipoca',      'pipoca@nekoshinobi.edu',    9, 'branca',  'ativo',      1, '2026-06-01');
