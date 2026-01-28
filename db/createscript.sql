-- Step : 01
-- ************************************************************************
-- Doel : Maak een nieuwe database aan: Achtbaan_2509a
-- ************************************************************************
-- Versie      Datum            Auteur          Wijziging
-- 01          2025-12-03       VerhoefJ        Nieuwe database
-- ************************************************************************

DROP DATABASE IF EXISTS Achtbaan_2509a;
CREATE DATABASE Achtbaan_2509a;
USE Achtbaan_2509a;

-- Step : 02
-- ************************************************************************
-- Doel : Maak een nieuwe tabel aan: HoogsteAchtbaanVanEuropa
-- ************************************************************************
-- Versie      Datum            Auteur          Wijziging
-- 01          2025-12-03       VerhoefJ        Tabel hoogste achtanen van Europa
-- ************************************************************************

CREATE TABLE HoogsteAchtbaanVanEuropa
(
     Id                  SMALLINT      UNSIGNED       NOT NULL                  AUTO_INCREMENT
    ,RollerCoaster       VARCHAR(50)                  NOT NULL
    ,Park                VARCHAR(50)                  NOT NULL
    ,Country             VARCHAR(50)                  NOT NULL
    ,TopSpeed            SMALLINT      UNSIGNED       NOT NULL
    ,Height              SMALLINT      UNSIGNED       NOT NULL
    ,YearOfConstruction  DATE                         NOT NULL
    ,IsActive            BIT                          NOT NULL                  DEFAULT 1
    ,Remark              VARCHAR(255)                     NULL                  DEFAULT NULL
    ,DateCreated         DATETIME(6)                  NOT NULL                  DEFAULT NOW(6)
    ,DateChanged         DATETIME(6)                  NOT NULL                  DEFAULT NOW(6)
    ,CONSTRAINT          PK_Id                        PRIMARY KEY CLUSTERED(Id)
) ENGINE=InnoDB;

-- Step : 03
-- ************************************************************************
-- Doel : Maak een nieuwe tabel aan: HoogsteAchtbaanVanEuropa
-- ************************************************************************
-- Versie      Datum            Auteur          Wijziging
-- 01          2025-12-03       VerhoefJ        Tabel hoogste achtanen van Europa
-- ************************************************************************

INSERT INTO HoogsteAchtbaanVanEuropa
(
     RollerCoaster
    ,Park
    ,Country
    ,TopSpeed
    ,Height
    ,YearOfConstruction
)

VALUES
 ('Red Force', 'Ferrari Land', 'Spain', 180, 112, '2017-04-07')
,('Shambhala', 'PortAventura Park', 'Spain', 134, 76, '2012-04-07')
,('Silver Star', 'Europa-Park', 'Germany', 130, 73, '2002-04-06')
,('Hyperion', 'Energylandia', 'Poland', 121, 77, '2018-08-14')
,('Leviathan', 'Canada''s Wonderland', 'Canada', 148, 93, '2012-05-06')