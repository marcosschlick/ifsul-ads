package br.edu.ifsul.veiculo;

import org.junit.jupiter.api.BeforeEach;
import org.junit.jupiter.api.DisplayName;
import org.junit.jupiter.api.Test;
import static org.junit.jupiter.api.Assertions.*;

public class PartidaComChecagensTest {
    private SistemaEletrico se;
    private SistemaCombustivel sc;
    private Motor motor;
    private Painel painel;
    private Luz luzIndicator;

    @BeforeEach
    void setup() {
        se = new SistemaEletrico();
        sc = new SistemaCombustivel();
        motor = new Motor();
        painel = new Painel();
        luzIndicator = new Luz(Luz.Tipo.INTERNA);
    }

    @Test
    @DisplayName("Partida com checagens elétricas, combustível e indicadores")
    void partidaComChecagens() {
        sc.setNivelCombustivel(50.0);
        se.setFuncional(true);

        if (se.isFuncional() && !sc.isCombustivelBaixo()) {
            motor.ligar();
            painel.setRpm(motor.getRpm());
            luzIndicator.ligar();
        }

        assertTrue(motor.isLigado());
        assertEquals(800, painel.getRpm());
        assertTrue(luzIndicator.isLigada());
    }
}