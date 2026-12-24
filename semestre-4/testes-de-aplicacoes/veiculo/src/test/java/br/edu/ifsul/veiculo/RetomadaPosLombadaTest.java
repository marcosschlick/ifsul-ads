package br.edu.ifsul.veiculo;

import org.junit.jupiter.api.BeforeEach;
import org.junit.jupiter.api.DisplayName;
import org.junit.jupiter.api.Test;
import static org.junit.jupiter.api.Assertions.*;

public class RetomadaPosLombadaTest {
    private Suspensao suspensao;
    private Transmissao transmissao;
    private Motor motor;
    private SistemaCombustivel sc;
    private Painel painel;

    @BeforeEach
    void setup() {
        suspensao = new Suspensao();
        transmissao = new Transmissao();
        motor = new Motor();
        sc = new SistemaCombustivel();
        painel = new Painel();
    }

    @Test
    @DisplayName("Retomada pós-lombada (suspensão, injeção, marcha)")
    void retomadaPosLombada() {
        suspensao.impactar();
        motor.setRpm(1500);
        sc.setNivelCombustivel(40.0);
        transmissao.setMarcha(2);

        painel.setRpm(motor.getRpm());
        painel.setMarchaAtual(transmissao.getMarchaAtual());

        assertFalse(suspensao.isEstabilizada());
        assertEquals(1500, painel.getRpm());
        assertEquals(2, painel.getMarchaAtual());
    }
}