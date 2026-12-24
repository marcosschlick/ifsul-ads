/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/UnitTests/JUnit5TestClass.java to edit this template
 */
package br.edu.ifsul.veiculo;

import org.junit.jupiter.api.AfterEach;
import org.junit.jupiter.api.AfterAll;
import org.junit.jupiter.api.BeforeEach;
import org.junit.jupiter.api.BeforeAll;
import org.junit.jupiter.api.Test;
import static org.junit.jupiter.api.Assertions.*;
import org.junit.jupiter.api.DisplayName;

/**
 *
 * @author abnerguedes
 */
public class IntegrarFreioLuz {
    
    private Luz luzFreio;
    private Freio freio;

    @BeforeEach
    void setup() {
        luzFreio = new Luz(Luz.Tipo.FREIO);
        freio = new Freio(luzFreio);
    }

    @Test
    @DisplayName("Acender luz de freio ao pressionar pedal")
    void deveAcenderLuzDeFreioAoPressionarPedal() {
        assertFalse(luzFreio.isLigada(), "Pré-condição: luz deve iniciar desligada");
        freio.pressionarPedal();
        assertTrue(freio.isPedalPressionado());
        assertTrue(luzFreio.isLigada(), "Luz de freio deve acender quando o pedal é pressionado");
    }

    @Test
    @DisplayName("Apagar luz de freio ao soltar pedal")
    void deveApagarLuzDeFreioAoSoltarPedal() {
        freio.pressionarPedal();
        freio.soltarPedal();
        assertFalse(luzFreio.isLigada(), "Luz de freio deve apagar quando o pedal é solto");
    }

    @Test
    @DisplayName("Não deve acender luz de freio queimada")
    void naoDeveAcenderLuzQueimada() {
        luzFreio.queimar();
        IllegalStateException ex = assertThrows(IllegalStateException.class, freio::pressionarPedal);
        assertEquals("Luz queimada", ex.getMessage());
        assertFalse(luzFreio.isLigada(), "Mesmo tentando acender, luz queimada permanece apagada");
    }

    @Test
    @DisplayName("Freio deve receber luz do tipo FREIO")
    void naoPermiteLuzDeTipoErrado() {
        Luz farol = new Luz(Luz.Tipo.FAROL);
        assertThrows(IllegalArgumentException.class, () -> new Freio(farol));
    }
}
