-- grafico_php.sql
-- Banco e tabela para a atividade (valores fictícios Gasolina, Cesta Básica, Dólar para 2000-2025)
CREATE DATABASE IF NOT EXISTS grafico_db DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE grafico_db;

CREATE TABLE IF NOT EXISTS indicadores (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ano INT NOT NULL UNIQUE,
  gasolina DECIMAL(10,2) NOT NULL,
  cesta_basica DECIMAL(10,2) NOT NULL,
  dolar DECIMAL(10,2) NOT NULL,
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Dados fictícios (2000-2025)
INSERT INTO indicadores (ano, gasolina, cesta_basica, dolar) VALUES (2000, 1.25, 196.4, 1.0);
INSERT INTO indicadores (ano, gasolina, cesta_basica, dolar) VALUES (2001, 1.24, 204.04, 1.07);
INSERT INTO indicadores (ano, gasolina, cesta_basica, dolar) VALUES (2002, 1.32, 201.38, 1.09);
INSERT INTO indicadores (ano, gasolina, cesta_basica, dolar) VALUES (2003, 1.28, 200.87, 1.13);
INSERT INTO indicadores (ano, gasolina, cesta_basica, dolar) VALUES (2004, 1.25, 200.05, 1.2);
INSERT INTO indicadores (ano, gasolina, cesta_basica, dolar) VALUES (2005, 1.29, 199.58, 1.26);
INSERT INTO indicadores (ano, gasolina, cesta_basica, dolar) VALUES (2006, 1.37, 195.69, 1.37);
INSERT INTO indicadores (ano, gasolina, cesta_basica, dolar) VALUES (2007, 1.43, 197.1, 1.34);
INSERT INTO indicadores (ano, gasolina, cesta_basica, dolar) VALUES (2008, 1.54, 198.47, 1.29);
INSERT INTO indicadores (ano, gasolina, cesta_basica, dolar) VALUES (2009, 1.51, 207.96, 1.36);
INSERT INTO indicadores (ano, gasolina, cesta_basica, dolar) VALUES (2010, 1.6, 215.94, 1.42);
INSERT INTO indicadores (ano, gasolina, cesta_basica, dolar) VALUES (2011, 1.72, 218.16, 1.48);
INSERT INTO indicadores (ano, gasolina, cesta_basica, dolar) VALUES (2012, 1.83, 224.59, 1.62);
INSERT INTO indicadores (ano, gasolina, cesta_basica, dolar) VALUES (2013, 1.89, 232.76, 1.55);
INSERT INTO indicadores (ano, gasolina, cesta_basica, dolar) VALUES (2014, 1.88, 233.49, 1.49);
INSERT INTO indicadores (ano, gasolina, cesta_basica, dolar) VALUES (2015, 1.87, 230.71, 1.49);
INSERT INTO indicadores (ano, gasolina, cesta_basica, dolar) VALUES (2016, 1.94, 232.83, 1.51);
INSERT INTO indicadores (ano, gasolina, cesta_basica, dolar) VALUES (2017, 1.93, 233.15, 1.67);
INSERT INTO indicadores (ano, gasolina, cesta_basica, dolar) VALUES (2018, 2.01, 239.85, 1.64);
INSERT INTO indicadores (ano, gasolina, cesta_basica, dolar) VALUES (2019, 2.11, 238.19, 1.66);
INSERT INTO indicadores (ano, gasolina, cesta_basica, dolar) VALUES (2020, 2.28, 245.62, 1.73);
INSERT INTO indicadores (ano, gasolina, cesta_basica, dolar) VALUES (2021, 2.38, 257.27, 1.87);
INSERT INTO indicadores (ano, gasolina, cesta_basica, dolar) VALUES (2022, 2.37, 252.79, 1.88);
INSERT INTO indicadores (ano, gasolina, cesta_basica, dolar) VALUES (2023, 2.37, 252.0, 2.09);
INSERT INTO indicadores (ano, gasolina, cesta_basica, dolar) VALUES (2024, 2.53, 253.3, 2.22);
INSERT INTO indicadores (ano, gasolina, cesta_basica, dolar) VALUES (2025, 2.56, 266.77, 2.28);