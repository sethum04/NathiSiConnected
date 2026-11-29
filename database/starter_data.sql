-- NathiSiConnected starter data
-- Import AFTER schema.sql. Contains only public lookup data
-- (municipal services, ticket statuses, wards). No user data.

INSERT INTO `municipal_services` (`ServiceID`, `ServiceName`, `ServiceDescription`, `ContactNumber`, `EmailAddress`) VALUES
(1, 'Electricity and Infrastructure', 'Power outages, streetlights and damaged electrical infrastructure', '046 603 6062', 'info@makana.gov.za'),
(2, 'Fire and Floods', 'Fires, flooded roads and blocked stormwater drains', '046 622 4444', 'info@makana.gov.za'),
(3, 'Governance and Financial Mismanagement', 'Misuse of municipal funds and lack of transparency', '0800 701 701', 'info@makana.gov.za'),
(4, 'Roads and Public Works', 'Potholes, damaged roads, pavements and signs', '046 603 6073', 'info@makana.gov.za'),
(5, 'Stray Animals', 'Stray, injured or abandoned animals', '046 622 3233', 'info@makana.gov.za'),
(6, 'Unlawful Land Occupation', 'Illegal occupation or construction on land', '046 603 6134', 'info@makana.gov.za'),
(7, 'Waste and Environment', 'Illegal dumping, uncollected waste and pollution', '046 603 6094', 'info@makana.gov.za'),
(8, 'Water and Sanitation Crisis', 'Water interruptions, leaks and sewage problems', '046 603 6140', 'info@makana.gov.za');

INSERT INTO `status` (`StatusID`, `StatusName`, `StatusDescription`) VALUES
(1, 'Open', 'Fault has been logged and is awaiting action'),
(2, 'In Progress', 'Fault is being worked on'),
(3, 'Resolved', 'Fault has been fixed and the ticket is closed'),
(4, 'Declined', 'Ticket was declined');

INSERT INTO `ward` (`WardID`, `WardNumber`, `WardName`) VALUES
(1, '1', 'Riebeeck East'),
(2, '2', 'Joza'),
(3, '3', 'Mary Waters'),
(4, '4', 'Kingswood'),
(5, '5', 'Phaphamani'),
(6, '6', 'Eluxolweni'),
(7, '7', 'Tantyi'),
(8, '8', 'Fortengland'),
(9, '9', 'Vukani'),
(10, '10', 'Fingo'),
(11, '11', 'King Flats'),
(12, '12', 'Rhodes');
