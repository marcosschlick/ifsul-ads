package br.edu.ifsul.veiculo;

import org.junit.jupiter.api.BeforeEach;
import org.junit.jupiter.api.DisplayName;
import org.junit.jupiter.api.Test;
import static org.junit.jupiter.api.Assertions.*;

public class PainelMostraRpmTest {
    private Motor motor;
    private Painel painel;

    @BeforeEach
    void setup() {
        motor = new Motor();
        painel = new Painel();
    }

    @Test
    @DisplayName("Painel mostra RPM após partida")
    void painelMostraRpm() {
        motor.ligar();
        painel.setRpm(motor.getRpm());

        assertEquals(800, painel.getRpm());
    }
}