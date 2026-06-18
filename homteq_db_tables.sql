
CREATE TABLE Product
(
	prodId              INT            AUTO_INCREMENT,
    prodName            VARCHAR(200)   NOT NULL,
    prodPicNameSmall    VARCHAR(200)   NOT NULL,
    prodPicNameLarge    VARCHAR(200)   NOT NULL,
    prodDescripShort    VARCHAR(1000), 
    prodDescripLong     VARCHAR(3000),
    prodPrice           DECIMAL(8,2)   NOT NULL,
    prodQuantity        INT            NOT NULL,
    CONSTRAINT          p_pid_pk       PRIMARY KEY (prodId)
);

INSERT INTO 
Product (prodName, prodPicNameSmall, prodPicNameLarge, prodDescripShort, prodDescripLong, prodPrice, prodQuantity)
VALUES 
('HIVE Active Heating Thermostat', 'hivesmall.png', 'hivebig.png', 'Hive Active Heating connects you and your 
heating system via an app on your mobile device to give you convenient
control over operating times from wherever you are.', 'With an all-new wall-mounted thermostat control unit,
Hive Active Heating looks great and can reduce the heating
bills in any home. With control from your mobile, laptop or tablet, you will never need to heat an empty home again.
Up to six heating events can be scheduled throughout the day, so you can wake up in comfort, cut the heating while
the house is empty and return to a comfortable home after a long day at work. ', 145.00, 35),
('AMAZON Echo Show 5', 'echosmall.png', 'echobig.png', 'Echo Show connects to Alexa to give you vivid visuals on a
5.5 screen with crisp full sound, all in a compact design that fits in any room, in any home,', 'See on-screen 
lyrics with Amazon Music. Set alarms and timers. Catch up on news highlights and film trailers. Follow step-by-step
recipes. See song lyrics (UK only) and album art with Amazon Music. The perfect size to bring all this and more to
any room, at a glance.', 65.99, 23),
('RING Video Doorbell 3', 'ringsmall.png', 'ringbig.png', 'Keep track of who is at your door with the Ring Video
Doorbell 3. Download the free Ring app and see, hear and speak to your visitors remotely.', 'See everything in 
detail with Full HD 1080p wide-angle video. Thanks to the built-in microphone with speakers you can easily 
communicate  with whoever is at your door. Get notified every time the movement is detected. Whether it is night
or day, the motion sensors with infrared night vision ensure you would not miss a single movement.', 150.00, 20),
('GOOGLE Nest Learning Thermostat', 'nestsmall.png', 'nestbig.png', 'Save energy with the 3rd-generation Nest 
Learning Thermostat. Featuring a stylish and slender design, you can control the temperature of your home using
your smart device.', 'You can access your Nest Thermostat remote control via a smartphone, tablet, or laptop to 
prepare the house for your arrival, and there is also control for your hot water tank, so you only heat what you need.
It is compatable with Smart Home products - with two Skills for Amazon Alexa voice control, and Google Assistant and
Google Home, making temperature control seamless.', 199.00, 21),
('LENOVO Smart Clock', 'lenovosmall.png', 'lenovobig.png', 'Get the best start to the day with the Lenovo Essential 
Smart Clock with Google Assistant. Wake up to the news, your favourite playlist, or your lamp gradually brightening
- whatever you like really.', 'Google Assistant works with over 40,000 smart home devices, including lights, plugs,
cameras, baby monitors, and thermostats. And it has a built-in nightlight, so you will never stumble on your late night 
walk to the fridge or toilet. The Lenovo Smart Clock can be grouped with other Chromecast speakers, so you can keep 
listening to the news as you head to the kitchen. Or ask the Assistant to cast a Netflix show to your Chromecast TV
for a lazy Sunday lie-in.', 39.00, 43);


CREATE TABLE Users 
(
  userId          INT            AUTO_INCREMENT,
  userType        VARCHAR(1)     NOT NULL,
  userFName       VARCHAR(100)   NOT NULL,
  userSName       VARCHAR(100)   NOT NULL,
  userAddress     VARCHAR(200)   NOT NULL,
  userPostCode    VARCHAR(20)    NOT NULL,
  userTelNo       VARCHAR(20)    NOT NULL,
  userEmail       VARCHAR(100)   NOT NULL UNIQUE,
  userPassword    VARCHAR(100)   NOT NULL,
  CONSTRAINT      u_uid_pk       PRIMARY KEY (userId)  
);


CREATE TABLE Orders (
  orderNo           INT             AUTO_INCREMENT,
  userId            INT             NOT NULL,
  orderDateTime     DATETIME        NOT NULL,
  orderTotal        DECIMAL(8,2)    NOT NULL DEFAULT '0.00',
  orderStatus       VARCHAR(50)     DEFAULT NULL,
  shippingDate      DATE            DEFAULT NULL,
  CONSTRAINT        o_ordno_pk      PRIMARY KEY (orderNo),
  CONSTRAINT        o_uid_fk        FOREIGN KEY (userId)  REFERENCES Users(userId) ON DELETE CASCADE
);


CREATE TABLE Order_Line (
  oderLineId        INT            AUTO_INCREMENT,
  orderNo           INT            NOT NULL,
  prodId            INT            NOT NULL,
  quantityOrdered   INT            NOT NULL,
  subTotal          DECIMAL(8,2)   NOT NULL DEFAULT '0.00',
  CONSTRAINT        ol_olno_pk     PRIMARY KEY (oderLineId),
  CONSTRAINT        ol_ordno_fk    FOREIGN KEY (orderNo) REFERENCES Orders(orderNo) ON DELETE CASCADE,
  CONSTRAINT        ol_prid_fk     FOREIGN KEY (prodId) REFERENCES Product(prodId) ON DELETE CASCADE
);








