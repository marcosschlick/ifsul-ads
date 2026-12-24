package br.edu.ifsul.veiculo;

import org.junit.jupiter.api.BeforeEach;
import org.junit.jupiter.api.DisplayName;
import org.junit.jupiter.api.Test;
import static org.junit.jupiter.api.Assertions.*;

public class PartidaSeguraComPortaFechadaCintoTest {
    private Porta porta;
    private Painel painel;
    private SistemaEletrico se;
    private SistemaCombustivel sc;
    private Motor motor;
    private Luz luzIndicator;
    private Banco banco;

    @BeforeEach
    void setup() {
        porta = new Porta();
        painel = new Painel();
        se = new SistemaEletrico();
        sc = new SistemaCombustivel();
        motor = new Motor();
        luzIndicator = new Luz(Luz.Tipo.INTERNA);
        banco = new Banco();
    }

    @Test
    @DisplayName("Partida segura com porta fechada e cinto")
    void partidaSeguraComPortaFechadaCinto() {
        porta.fechar();
        porta.colocarCinto();
        banco.setOcupado(true);
        se.setFuncional(true);
        sc.setNivelCombustivel(50.0);

        boolean partidaEfetuada = false;
        if (!porta.isAberta() && porta.isCintoColocado() && banco.isOcupado() &&
                se.isFuncional() && !sc.isCombustivelBaixo()) {
            motor.ligar();
            painel.setRpm(motor.getRpm());
            luzIndicator.ligar();
            partidaEfetuada = true;
        }

        assertTrue(partidaEfetuada);
        assertTrue(motor.isLigado());
        assertEquals(800, painel.getRpm());
        assertTrue(luzIndicator.isLigada());
    }
}