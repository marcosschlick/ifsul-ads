package br.edu.ifsul.veiculo;

import org.junit.jupiter.api.BeforeEach;
import org.junit.jupiter.api.DisplayName;
import org.junit.jupiter.api.Test;
import static org.junit.jupiter.api.Assertions.*;

public class ViagemNoturnaEconomicaTest {
    private Luz farol;
    private Motor motor;
    private SistemaCombustivel sc;
    private SistemaDirecao direcao;
    private Painel painel;

    @BeforeEach
    void setup() {
        farol = new Luz(Luz.Tipo.FAROL);
        motor = new Motor();
        sc = new SistemaCombustivel();
        direcao = new SistemaDirecao();
        painel = new Painel();
    }

    @Test
    @DisplayName("Viagem noturna econômica")
    void viagemNoturnaEconomica() {
        farol.ligar();
        motor.setRpm(2000);
        sc.setNivelCombustivel(30.0);
        direcao.ativar();

        painel.setRpm(motor.getRpm());

        assertTrue(farol.isLigada());
        assertEquals(2000, painel.getRpm());
        assertTrue(direcao.isAtiva());
    }
}