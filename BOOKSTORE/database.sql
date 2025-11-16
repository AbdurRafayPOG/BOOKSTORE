-- Created by Abdur Rafay Imran
-- GitHub: https://github.com/AbdurRafayPOG


CREATE TABLE Book(
    BookID varchar(50),
    BookTitle varchar(200),
    ISBN varchar(20),
    Price double(12,2),
    Author varchar(128),
    Type varchar(128),
    Genre varchar(50),
    Image varchar(128),
    Description text,
    PRIMARY KEY (BookID)
);

CREATE TABLE Users(
    UserID int not null AUTO_INCREMENT,
    UserName varchar(128),
    Password varchar(16),
    PRIMARY KEY (UserID)
);

CREATE TABLE Customer (
    CustomerID int not null AUTO_INCREMENT,
    CustomerName varchar(128),
    CustomerPhone varchar(12),
    CustomerIC varchar(14),
    CustomerEmail varchar(200),
    CustomerAddress varchar(200),
    CustomerGender varchar(10),
    UserID int,
    PRIMARY KEY (CustomerID),
    CONSTRAINT FOREIGN KEY (UserID) REFERENCES Users(UserID) ON DELETE SET NULL ON UPDATE CASCADE
);

CREATE TABLE `Order`(
    OrderID int not null AUTO_INCREMENT,
    ReceiptNo VARCHAR(50),
    CustomerID int,
    BookID varchar(50),
    DatePurchase datetime,
    Quantity int,
    TotalPrice double(12,2),
    ShippingFee double(12,2),
    GrandTotal double(12,2),
    Status varchar(1),
    PRIMARY KEY (OrderID),
    CONSTRAINT FOREIGN KEY (BookID) REFERENCES Book(BookID) ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT FOREIGN KEY (CustomerID) REFERENCES Customer(CustomerID) ON DELETE SET NULL ON UPDATE CASCADE
);

CREATE TABLE Cart(
    CartID int not null AUTO_INCREMENT,
    CustomerID int,
    CustomerName varchar(128),  -- Added for display, but not as FK
    BookID varchar(50),
    Price double(12,2),
    Quantity int,
    TotalPrice double(12,2),
    PRIMARY KEY (CartID),
    CONSTRAINT FOREIGN KEY (BookID) REFERENCES Book(BookID) ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT FOREIGN KEY (CustomerID) REFERENCES Customer(CustomerID) ON DELETE SET NULL ON UPDATE CASCADE
);
-- Sample data for books (8 books per genre)
INSERT INTO `book` VALUES 
-- Romance
('R-001','The Notebook','978-044-652-080',6000,'Nicholas Sparks','Novel','Romance','./image/romance/romance_1.jpg','A romantic tale of love that survives all obstacles.'),
('R-002','Pride and Prejudice','978-014-143-951',5500,'Jane Austen','Novel','Romance','./image/romance/romance_2.jpg','Classic romance about Elizabeth Bennet and Mr. Darcy.'),
('R-003','Me Before You','978-014-312-454',7400,'Jojo Moyes','Novel','Romance','./image/romance/romance_3.jpg','A love story that will break your heart.'),
('R-004','The Fault in Our Stars','978-014-242-417',7600,'John Green','Novel','Romance','./image/romance/romance_4.jpg','A heartbreaking love story about two teens with cancer.'),
('R-005','Outlander','978-044-024-294',5600,'Diana Gabaldon','Novel','Romance','./image/romance/romance_5.jpg','Historical romance with time travel elements.'),
('R-006','The Hating Game','978-006-243-959',4900,'Sally Thorne','Novel','Romance','./image/romance/romance_6.jpg','A hilarious office romance.'),
('R-007','Red, White & Royal Blue','978-125-031-746',5350,'Casey McQuiston','Novel','Romance','./image/romance/romance_7.jpg','A gay romance between the First Son and a Prince.'),
('R-008','The Kiss Quotient','978-045-149-080',4450,'Helen Hoang','Novel','Romance','./image/romance/romance_8.jpg','A unique romance featuring an autistic heroine.'),

-- Fantasy
('F-001','The Hobbit','978-026-110-221',5800,'J.R.R. Tolkien','Novel','Fantasy','./image/fantasy/fantasy_1.jpg','Bilbo Baggins embarks on an epic adventure.'),
('F-002',"Harry Potter and the Sorcerer's Stone",'978-074-753-269',7000,'J.K. Rowling','Novel','Fantasy','./image/fantasy/fantasy_2.jpg',"The beginning of Harry's magical journey."),
('F-003','The Name of the Wind','978-075-640-474',5900,'Patrick Rothfuss','Novel','Fantasy','./image/fantasy/fantasy_3.jpg','The story of Kvothe, an adventurer and musician.'),
('F-004','A Game of Thrones','978-055-310-354',4700,'George R.R. Martin','Novel','Fantasy','./image/fantasy/fantasy_4.jpg','The first book in the Song of Ice and Fire series.'),
('F-005','The Way of Kings','978-076-532-635',6200,'Brandon Sanderson','Novel','Fantasy','./image/fantasy/fantasy_5.jpg','Epic fantasy with a unique magic system.'),
('F-006','Mistborn: The Final Empire','978-076-531-178',7950,'Brandon Sanderson','Novel','Fantasy','./image/fantasy/fantasy_6.jpg','A heist story set in a fantasy world.'),
('F-007','The Lies of Locke Lamora','978-055-358-894',5850,'Scott Lynch','Novel','Fantasy','./image/fantasy/fantasy_7.jpg','A fantasy crime novel with witty dialogue.'),
('F-008','The Priory of the Orange Tree','978-163-557-030',6050,'Samantha Shannon','Novel','Fantasy','./image/fantasy/fantasy_8.jpg','A feminist fantasy epic with dragons.'),

-- Mystery
('M-001','Gone Girl','978-030-758-836',6690,'Gillian Flynn','Novel','Mystery','./image/mystery/mystery_1.jpg','A woman disappears on her fifth wedding anniversary.'),
('M-002','The Girl with the Dragon Tattoo','978-030-726-975',5700,'Stieg Larsson','Novel','Mystery','./image/mystery/mystery_2.jpg','A journalist and hacker investigate a disappearance.'),
('M-003','The Silent Patient','978-125-030-170',7550,'Alex Michaelides','Novel','Mystery','./image/mystery/mystery_3.jpg','A woman shoots her husband and then stops speaking.'),
('M-004','The Da Vinci Code','978-030-747-428',4650,'Dan Brown','Novel','Mystery','./image/mystery/mystery_4.jpg','A symbologist uncovers a religious mystery.'),
('M-005','Big Little Lies','978-039-958-719',5500,'Liane Moriarty','Novel','Mystery','./image/mystery/mystery_5.jpg','A murder happens at a school trivia night.'),
('M-006','The Woman in the Window','978-006-267-842',5450,'A.J. Finn','Novel','Mystery','./image/mystery/mystery_6.jpg','An agoraphobic woman thinks she witnesses a crime.'),
('M-007','Sharp Objects','978-030-734-155',6400,'Gillian Flynn','Novel','Mystery','./image/mystery/mystery_7.jpg','A journalist returns to her hometown to cover murders.'),
('M-008','And Then There Were None','978-006-207-350',5350,'Agatha Christie','Novel','Mystery','./image/mystery/mystery_8.jpg','Ten strangers are invited to an island and start dying.'),

-- Thriller
('T-001','The Girl on the Train','978-159-463-402',5750,'Paula Hawkins','Novel','Thriller','./image/thriller/thriller_1.jpg','A woman becomes entangled in a missing person investigation.'),
('T-002','The Silent Patient','978-125-030-170',4800,'Alex Michaelides','Novel','Thriller','./image/thriller/thriller_2.jpg','A woman shoots her husband and then stops speaking.'),
('T-003','The Woman in Cabin 10','978-150-113-294',5650,'Ruth Ware','Novel','Thriller','./image/thriller/thriller_3.jpg','A journalist thinks she witnesses a murder on a cruise.'),
('T-004','The Couple Next Door','978-073-522-109',4770,'Shari Lapena','Novel','Thriller','./image/thriller/thriller_4.jpg',"A couple's baby disappears while they're at a dinner party."),
('T-005','The Last Thing He Told Me','978-150-117-135',6670,'Laura Dave','Novel','Thriller','./image/thriller/thriller_5.jpg',"A woman's husband disappears, leaving only a note."),
('T-006','Behind Closed Doors','978-125-012-100',6550,'B.A. Paris','Novel','Thriller','./image/thriller/thriller_6.jpg',"A perfect marriage isn't what it seems."),
('T-007','The Wife Between Us','978-125-013-092',5500,'Greer Hendricks','Novel','Thriller','./image/thriller/thriller_7.jpg','A twisty thriller about a jealous ex-wife.'),
('T-008','The Chain','978-052-553-364',7450,'Adrian McKinty','Novel','Thriller','./image/thriller/thriller_8.jpg','A parent must kidnap another child to save their own.'),

-- Horror
('H-001','The Shining','978-030-774-366',6900,'Stephen King','Novel','Horror','./image/horror/horror_1.jpg','A family becomes the winter caretakers of a haunted hotel.'),
('H-002','It','978-150-114-297',4500,'Stephen King','Novel','Horror','./image/horror/horror_2.jpg','Children are terrorized by an evil clown.'),
('H-003','The Haunting of Hill House','978-014-312-235',5800,'Shirley Jackson','Novel','Horror','./image/horror/horror_3.jpg','Four people investigate a haunted house.'),
('H-004','Bird Box','978-006-225-966',5700,'Josh Malerman','Novel','Horror','./image/horror/horror_4.jpg',"Creatures drive people to violence if they're seen."),
('H-005','House of Leaves','978-037-570-376',4100,'Mark Z. Danielewski','Novel','Horror','./image/horror/horror_5.jpg','A house is bigger on the inside than the outside.'),
('H-006','The Exorcist','978-006-100-722',6950,'William Peter Blatty','Novel','Horror','./image/horror/horror_6.jpg','A young girl is possessed by a demon.'),
('H-007','Pet Sematary','978-150-115-670',5850,'Stephen King','Novel','Horror','./image/horror/horror_7.jpg','A burial ground brings the dead back to life.'),
('H-008','The Silent Companions','978-168-331-540',4750,'Laura Purcell','Novel','Horror','./image/horror/horror_8.jpg','A woman discovers creepy wooden figures in her new home.'),

-- Historical Fiction
('HF-001','The Book Thief','978-037-584-221',5200,'Markus Zusak','Novel','Historical','./image/historical/historical_1.jpg','A young girl steals books in Nazi Germany.'),
('HF-002','All the Light We Cannot See','978-150-117-321',6300,'Anthony Doerr','Novel','Historical','./image/historical/historical_2.jpg','A blind French girl and a German boy in WWII.'),
('HF-003','The Nightingale','978-031-257-723',4100,'Kristin Hannah','Novel','Historical','./image/historical/historical_3.jpg','Two sisters in France during WWII.'),
('HF-004','The Alice Network','978-006-265-420',5000,'Kate Quinn','Novel','Historical','./image/historical/historical_4.jpg','A female spy network in WWI.'),
('HF-005','The Tattooist of Auschwitz','978-006-279-716',7950,'Heather Morris','Novel','Historical','./image/historical/historical_5.jpg','A love story in a concentration camp.'),
('HF-006','The Pillars of the Earth','978-045-120-714',6400,'Ken Follett','Novel','Historical','./image/historical/historical_6.jpg','The building of a cathedral in medieval England.'),
('HF-007','Wolf Hall','978-031-242-998',4250,'Hilary Mantel','Novel','Historical','./image/historical/historical_7.jpg',"The rise of Thomas Cromwell in Henry VIII's court."),
('HF-008','The Paris Wife','978-034-552-131',5050,'Paula McLain','Novel','Historical','./image/historical/historical_8.jpg',"Ernest Hemingway's first marriage."),

-- Adventure
('A-001','Treasure Island','978-014-132-100',5800,'Robert Louis Stevenson','Novel','Adventure','./image/adventure/adventure_1.jpg','A young boy searches for buried treasure.'),
('A-002','The Count of Monte Cristo','978-014-044-926',4200,'Alexandre Dumas','Novel','Adventure','./image/adventure/adventure_2.jpg','A man seeks revenge after being wrongfully imprisoned.'),
('A-003','Jurassic Park','978-034-537-077',4000,'Michael Crichton','Novel','Adventure','./image/adventure/adventure_3.jpg','A theme park with cloned dinosaurs goes wrong.'),
('A-004','The Lost World','978-034-540-288',3999,'Michael Crichton','Novel','Adventure','./image/adventure/adventure_4.jpg','Sequel to Jurassic Park with more dinosaurs.'),
('A-005',"King Solomon's Mines",'978-014-043-475',4950,'H. Rider Haggard','Novel','Adventure','./image/adventure/adventure_5.jpg','An expedition to find a legendary diamond mine.'),
('A-006','Around the World in Eighty Days','978-014-062-031',5650,'Jules Verne','Novel','Adventure','./image/adventure/adventure_6.jpg','A man attempts to circumnavigate the globe.'),
('A-007','The Three Musketeers','978-014-310-500',4850,'Alexandre Dumas','Novel','Adventure','./image/adventure/adventure_7.jpg',"A young man joins the king's musketeers."),
('A-008','The Call of the Wild','978-014-132-103',5700,'Jack London','Novel','Adventure','./image/adventure/adventure_8.jpg',"A dog's journey in the Yukon during the Gold Rush."),

-- Computer Science
('CS-001','Clean Code','978-013-235-088',7500,'Robert C. Martin','Technical','Computer','./image/computer/computer_1.jpg','A handbook of agile software craftsmanship.'),
('CS-002','Design Patterns','978-020-163-361',4800,'Erich Gamma','Technical','Computer','./image/computer/computer_2.jpg','Elements of reusable object-oriented software.'),
('CS-003','The Pragmatic Programmer','978-020-161-622',7600,'Andrew Hunt','Technical','Computer','./image/computer/computer_3.jpg','Your journey to mastery in programming.'),
('CS-004','Introduction to Algorithms','978-026-203-384',5000,'Thomas H. Cormen','Technical','Computer','./image/computer/computer_4.jpg','The standard textbook on algorithms.'),
('CS-005','Structure and Interpretation of Computer Programs','978-026-251-087',6700,'Harold Abelson','Technical','Computer','./image/computer/computer_5.jpg','A classic computer science textbook.'),
('CS-006','Code Complete','978-073-561-967',4900,'Steve McConnell','Technical','Computer','./image/computer/computer_6.jpg','A practical handbook of software construction.'),
('CS-007','The Mythical Man-Month','978-020-183-595',6300,'Fred Brooks','Technical','Computer','./image/computer/computer_7.jpg','Essays on software engineering.'),
('CS-008','Cracking the Coding Interview','978-098-478-286',5900,'Gayle Laakmann McDowell','Technical','Computer','./image/computer/computer_8.jpg','189 programming questions and solutions.'),

-- Cookbooks
('CB-001','Salt, Fat, Acid, Heat','978-147-675-383',5200,'Samin Nosrat','Cookbook','Cookbooks','./image/cookbooks/cookbook_1.jpg','Mastering the elements of good cooking.'),
('CB-002','The Joy of Cooking','978-074-324-626',5100,'Irma S. Rombauer','Cookbook','Cookbooks','./image/cookbooks/cookbook_2.jpg','The all-purpose cookbook.'),
('CB-003','Mastering the Art of French Cooking','978-037-541-340',4600,'Julia Child','Cookbook','Cookbooks','./image/cookbooks/cookbook_3.jpg','The classic French cookbook.'),
('CB-004','The Food Lab','978-039-308-108',4900,'J. Kenji López-Alt','Cookbook','Cookbooks','./image/cookbooks/cookbook_4.jpg','Better home cooking through science.'),
('CB-005','Plenty','978-081-187-831',4500,'Yotam Ottolenghi','Cookbook','Cookbooks','./image/cookbooks/cookbook_5.jpg','Vibrant vegetable recipes.'),
('CB-006','How to Cook Everything','978-076-457-865',4900,'Mark Bittman','Cookbook','Cookbooks','./image/cookbooks/cookbook_6.jpg','Simple recipes for great food.'),
('CB-007','The Flavor Bible','978-031-611-840',5800,'Karen Page','Cookbook','Cookbooks','./image/cookbooks/cookbook_7.jpg','The essential guide to culinary creativity.'),
('CB-008','On Food and Cooking','978-068-480-001',6500,'Harold McGee','Cookbook','Cookbooks','./image/cookbooks/cookbook_8.jpg','The science and lore of the kitchen.');

