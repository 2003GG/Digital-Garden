USE garden;
SELECT * from themes;
CREATE TABLE users(
    id INT PRIMARY KEY AUTO_INCREMENT,
    first_name VARCHAR(30),
     last_name VARCHAR(30),
      email VARCHAR(30),
       phone_number VARCHAR(30)
);

CREATE TABLE themes(
   id INT PRIMARY KEY AUTO_INCREMENT,
   name VARCHAR(30),
    color VARCHAR(30),
    tag VARCHAR(30),
    user_id INT,
    FOREIGN KEY(user_id) REFERENCES users(id)
  );
  CREATE Table notes(
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(30),
    date_creation DATETIME,
    theme_id INT,
    FOREIGN KEY(theme_id)REFERENCES themes(id)
  );

 SELECT * FROM users;
 SELECT name, color,description FROM themes INNER join users ON themes.user_id = users.id;
 
 
 
