USE smartbudget;

-- Insert default categories
INSERT INTO categories (name, type, is_default, color, icon) VALUES
('Salaire', 'income', TRUE, '#28a745', 'money-bill'),
('Prime', 'income', TRUE, '#20c997', 'gift'),
('Investissements', 'income', TRUE, '#17a2b8', 'chart-line'),
('Autre revenu', 'income', TRUE, '#6f42c1', 'coins'),
('Alimentation', 'expense', TRUE, '#dc3545', 'shopping-cart'),
('Logement', 'expense', TRUE, '#fd7e14', 'home'),
('Transport', 'expense', TRUE, '#ffc107', 'car'),
('Loisirs', 'expense', TRUE, '#e83e8c', 'film'),
('Santé', 'expense', TRUE, '#6f42c1', 'heart'),
('Éducation', 'expense', TRUE, '#20c997', 'book'),
('Autre dépense', 'expense', TRUE, '#6c757d', 'receipt');

-- Insert sample community posts
INSERT INTO posts (user_id, title, content, type, likes_count, comments_count) VALUES
(1, 'Mon premier objectif d\'épargne', 'Je vise à économiser 5000€ pour un voyage au Japon d\'ici l\'année prochaine! 💰✈️', 'goal', 5, 2),
(1, 'Conseil budget', 'J\'ai réduit mes dépenses alimentaires de 30% en planifiant mes repas à l\'avance. Ça marche vraiment! 🍽️', 'tip', 8, 3),
(1, 'Objectif atteint! 🎉', 'J\'ai finalement atteint mon objectif d\'épargne pour l\'acompte de mon appartement! Merci à tous pour votre soutien!', 'achievement', 15, 10);