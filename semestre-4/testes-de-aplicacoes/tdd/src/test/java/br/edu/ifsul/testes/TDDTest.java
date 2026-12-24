package br.edu.ifsul.testes;

import org.junit.jupiter.api.*;
import java.time.Duration;
import java.time.LocalDate;
import java.util.List;
import static org.junit.jupiter.api.Assertions.*;

class TDDTest {
    private TDD tdd;

    @BeforeEach
    void setUp() {
        tdd = new TDD();
    }

    @Test
    @DisplayName("Soma de inteiros")
    void somar() {
        assertEquals(7, tdd.somar(3, 4));
    }

    @Test
    @DisplayName("Divisão com tolerância")
    void dividir() {
        assertEquals(3.3333, tdd.dividir(10, 3), 0.0001);
    }

    @Test
    @DisplayName("Conversão para maiúsculas")
    void emMaiuscula() {
        assertEquals("ABNER", tdd.emMaiuscula("Abner"));
    }

    @Test
    @DisplayName("Ordenação de lista")
    void ordenar() {
        assertIterableEquals(List.of(1, 2, 3), tdd.ordenar(List.of(3, 1, 2)));
    }

    @Test
    @DisplayName("Saque com saldo insuficiente")
    void sacar() {
        tdd.depositar(200);
        assertThrows(IllegalArgumentException.class, () -> tdd.sacar(1000));
    }

    @Test
    @DisplayName("Depósito altera estado")
    void depositar() {
        tdd.depositar(350);
        tdd.depositar(150);
        assertAll(
                () -> assertEquals(500, tdd.getSaldo()),
                () -> assertTrue(tdd.isAtiva())
        );
    }

    @Test
    @DisplayName("Geração de array de pares")
    void gerarPares() {
        assertArrayEquals(new int[]{0, 2, 4, 6, 8}, tdd.gerarPares(5));
    }

    @Test
    @DisplayName("Busca por ID não nula")
    void buscarPorId() {
        assertNotNull(tdd.buscarPorId(42));
    }

    @Test
    @DisplayName("Clonagem de objeto")
    void clonar() {
        tdd.depositar(100);
        TDD clone = tdd.clonar();
        assertNotSame(tdd, clone);
        assertEquals(tdd.getSaldo(), clone.getSaldo());
    }

    @Test
    @DisplayName("Adição de dias à data")
    void addDias() {
        assertEquals(
                LocalDate.of(2025, 9, 11),
                TDD.addDias(LocalDate.of(2025, 9, 1), 10)
        );
    }

    @Test
    @DisplayName("Filtro de números pares")
    void filtrarPares() {
        assertIterableEquals(
                List.of(2, 4, 6),
                TDD.filtrarPares(List.of(1, 2, 3, 4, 5, 6))
        );
    }

    @Test
    @DisplayName("Execução dentro do tempo limite")
    void calcular() {
        assertTimeout(Duration.ofMillis(5), () -> tdd.calcular());
    }
}