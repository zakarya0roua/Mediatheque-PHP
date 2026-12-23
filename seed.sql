USE mediatheque;

INSERT INTO categories(libelle) VALUES
('Programmation'),
('Cybersécurité'),
('Systèmes et Linux'),
('Intelligence artificielle'),
('Algorithmique'),
('Architecture et génie logiciel'),
('Culture informatique');
SELECT * FROM categories;

INSERT INTO ouvrages(titre, auteur, isbn, annee_publication, nombre_exemplaires)
VALUES
('You Don''t Know JS Yet', 'Kyle Simpson', '9798602477429', 2020, 4),
('Eloquent JavaScript', 'Marijn Haverbeke', '9781593279509', 2018, 4),
('The C Programming Language', 'Brian W. Kernighan, Dennis M. Ritchie', '9780131103627', 1988, 5),
('Effective C++ Third Edition', 'Scott Meyers', '9780321334879', 2005, 2),
('Rust for Rustaceans', 'Jon Gjengset', '9781718501850', 2021, 2),
('Bug Bounty Bootcamp', 'Vickie Li', '9781718501546', 2021, 2),
('Android Hacker''s Handbook', 'Joshua J. Drake, Zachary G. K. Hirtz, Greg Shipley, Chetan S. M.', '9781118608647', 2014, 2),
('A Guide to Kernel Exploitation', 'Enrico Perla, Massimiliano Oldani', '9781597494861', 2010, 2),
('Black Hat Go', 'Tom Steele, Chris Patten, Sophie Kottmann', '9781593278656', 2020, 3),
('The Art of Unix Programming', 'Eric S. Raymond', '9780131429017', 2003, 2),
('How Linux Works', 'Brian Ward', '9781718500402', 2021, 3),
('Linux Kernel Development', 'Robert Love', '9780672329463', 2010, 2),
('Machine Learning with PyTorch and Scikit-Learn', 'Sebastian Raschka, Yuxi Liu, Vahid Mirjalili', '9781801819312', 2022, 3),
('Grokking Deep Learning', 'Andrew W. Trask', '9781617293702', 2019, 3),
('Programming Pearls', 'Jon Bentley', '9780201657883', 1999, 3),
('A Common-Sense Guide to Data Structures and Algorithms', 'Jay Wengrow', '9781680507225', 2020, 4),
('Cracking the Coding Interview', 'Gayle Laakmann McDowell', '9780984782857', 2015, 4),
('Clean Architecture', 'Robert C. Martin', '9780134494166', 2017, 4),
('The Clean Coder', 'Robert C. Martin', '9780137081073', 2011, 3),
('The Mythical Man-Month', 'Frederick P. Brooks Jr.', '9780201835953', 1995, 2),
('Code: The Hidden Language', 'Charles Petzold', '9780137909100', 2022, 3),
('Gödel, Escher, Bach', 'Douglas R. Hofstadter', '9780465026562', 1999, 2);



SELECT * FROM ouvrages;


INSERT INTO adherents(nom, prenom, email, telephone, date_inscription, statut)
VALUES
('Alami', 'Youssef', 'youssef.alami@example.com', '0612345678', '2026-01-10', 'actif'),
('Bennani', 'Sara', 'sara.bennani@example.com', '0623456789', '2026-02-15', 'actif'),
('Idrissi', 'Omar', 'omar.idrissi@example.com', '0634567890', '2026-03-20', 'suspendu'),
('Tazi', 'Salma', 'salma.tazi@example.com', '0645678901', '2026-04-05', 'actif'),
('Fassi', 'Hamza', 'hamza.fassi@example.com', '0656789012', '2026-05-12', 'actif'),
('Mansouri', 'Aya', 'aya.mansouri@example.com', '0667890123', '2026-06-18', 'suspendu'),
('Chraibi', 'Anas', 'anas.chraibi@example.com', '0678901234', '2026-07-22', 'actif'),
('Berrada', 'Imane', 'imane.berrada@example.com', '0689012345', '2026-08-09', 'actif'),
('Alaoui', 'Mehdi', 'mehdi.alaoui@example.com', '0690123456', '2026-09-14', 'actif'),
('Naciri', 'Lina', 'lina.naciri@example.com', '0601234567', '2026-10-25', 'actif');


SELECT * FROM adherents;

-- Prets

SELECT id, nom, prenom FROM adherents;


INSERT INTO prets (
    date_sortie,
    date_retour_prevue,
    date_retour_reelle,
    adherent_id,
    ouvrage_id
)
VALUES 
('2026-12-01', '2026-12-15', NULL, 1, 1),
('2026-12-03', '2026-12-17', NULL, 2, 2),
('2026-12-05', '2026-12-19', NULL, 3, 3),
('2026-12-07', '2026-12-21', NULL, 4, 4),
('2026-11-01', '2026-11-15', '2026-11-12', 5, 5),
('2026-11-03', '2026-11-17', '2026-11-16', 6, 6),
('2026-11-05', '2026-11-19', '2026-11-18', 7, 7),
('2026-11-07', '2026-11-21', '2026-11-20', 8, 8),
('2026-11-09', '2026-11-23', '2026-11-22', 9, 9),
('2026-10-01', '2026-10-15', '2026-10-20', 10, 10),
('2026-10-03', '2026-10-17', '2026-10-25', 1, 11),
('2026-10-05', '2026-10-19', '2026-10-23', 2, 12),
('2026-10-07', '2026-10-21', '2026-10-28', 3, 13),
('2026-10-09', '2026-10-23', '2026-10-30', 4, 14),
('2026-10-11', '2026-10-25', '2026-10-29', 5, 15);


INSERT INTO ouvrage_categories (ouvrage_id, categorie_id)
VALUES
 (1, 1), (2, 1), (3, 1), (4, 1), (5, 1),
 (6, 2), (7, 2), (8, 2), (9, 2),
 (10, 3), (11, 3), (12, 3),
 (13, 4), (14, 4),
 (15, 5), (16, 5), (17, 5),
 (18, 1), (19, 1),
 (20, 6), (21, 6),
 (22, 7);