/**
 * Ana Ekran - 2x2 Grid Layout
 * 
 * 4 ana özellik:
 * 1. Satış Platform
 * 2. Veteriner Hizmeti
 * 3. Kayıp Pet
 * 4. Çiftleştirme
 */

import React from 'react';
import {
  View,
  Text,
  StyleSheet,
  TouchableOpacity,
  ScrollView,
  Dimensions,
  StatusBar,
  SafeAreaView,
} from 'react-native';
import Icon from 'react-native-vector-icons/MaterialCommunityIcons';

const { width } = Dimensions.get('window');
const CARD_MARGIN = 12;
const CARD_WIDTH = (width - CARD_MARGIN * 6) / 2;

interface FeatureCardProps {
  title: string;
  subtitle: string;
  icon: string;
  color: string;
  onPress: () => void;
}

const FeatureCard: React.FC<FeatureCardProps> = ({
  title,
  subtitle,
  icon,
  color,
  onPress,
}) => (
  <TouchableOpacity
    style={[styles.card, { borderLeftColor: color }]}
    onPress={onPress}
    activeOpacity={0.8}
  >
    <View style={[styles.iconContainer, { backgroundColor: color + '20' }]}>
      <Icon name={icon} size={32} color={color} />
    </View>
    <Text style={styles.cardTitle}>{title}</Text>
    <Text style={styles.cardSubtitle}>{subtitle}</Text>
  </TouchableOpacity>
);

interface HomeScreenProps {
  navigation: any;
}

const HomeScreen: React.FC<HomeScreenProps> = ({ navigation }) => {
  const features = [
    {
      id: 1,
      title: 'Satış Platform',
      subtitle: 'Ürünler ve hizmetler',
      icon: 'storefront',
      color: '#3b82f6', // Mavi
      route: 'Products',
    },
    {
      id: 2,
      title: 'Veteriner Hizmeti',
      subtitle: 'Randevu ve sağlık',
      icon: 'stethoscope',
      color: '#22c55e', // Yeşil
      route: 'Appointments',
    },
    {
      id: 3,
      title: 'Kayıp Pet',
      subtitle: 'Bulma ve buldurma',
      icon: 'magnify',
      color: '#f97316', // Turuncu
      route: 'LostPets',
    },
    {
      id: 4,
      title: 'Çiftleştirme',
      subtitle: 'Kayıtlı üretim',
      icon: 'heart',
      color: '#a855f7', // Mor
      route: 'Breeding',
    },
  ];

  const handleFeaturePress = (route: string) => {
    navigation.navigate(route);
  };

  return (
    <SafeAreaView style={styles.container}>
      <StatusBar barStyle="dark-content" backgroundColor="#f8f9fa" />
      
      <ScrollView
        style={styles.scrollView}
        showsVerticalScrollIndicator={false}
        contentContainerStyle={styles.contentContainer}
      >
        {/* Header */}
        <View style={styles.header}>
          <Text style={styles.greeting}>Hoş Geldiniz</Text>
          <Text style={styles.subtitle}>PetShop Marketplace</Text>
        </View>

        {/* Main Features Grid */}
        <View style={styles.featuresSection}>
          <Text style={styles.sectionTitle}>Ana Hizmetlerimiz</Text>
          <View style={styles.grid}>
            {features.map((feature) => (
              <FeatureCard
                key={feature.id}
                title={feature.title}
                subtitle={feature.subtitle}
                icon={feature.icon}
                color={feature.color}
                onPress={() => handleFeaturePress(feature.route)}
              />
            ))}
          </View>
        </View>

        {/* A1 Special Feature */}
        <TouchableOpacity
          style={styles.aiCard}
          onPress={() => navigation.navigate('AI')}
          activeOpacity={0.8}
        >
          <View style={styles.aiIconContainer}>
            <Text style={styles.aiText}>A1</Text>
          </View>
          <View style={styles.aiContent}>
            <Text style={styles.aiTitle}>AI Asistan</Text>
            <Text style={styles.aiSubtitle}>Akıllı destek ve öneriler</Text>
          </View>
          <Icon name="chevron-right" size={24} color="#fff" />
        </TouchableOpacity>

        {/* Additional Services */}
        <View style={styles.additionalSection}>
          <Text style={styles.sectionTitle}>Diğer Hizmetlerimiz</Text>
          <View style={styles.additionalGrid}>
            <TouchableOpacity
              style={styles.additionalCard}
              onPress={() => navigation.navigate('Shopping')}
            >
              <Icon name="shopping-bag" size={24} color="#ef4444" />
              <Text style={styles.additionalText}>Alışveriş</Text>
            </TouchableOpacity>

            <TouchableOpacity
              style={styles.additionalCard}
              onPress={() => navigation.navigate('MyPets')}
            >
              <Icon name="paw" size={24} color="#eab308" />
              <Text style={styles.additionalText}>Petlerim</Text>
            </TouchableOpacity>

            <TouchableOpacity
              style={styles.additionalCard}
              onPress={() => navigation.navigate('MyOrders')}
            >
              <Icon name="package-variant" size={24} color="#6366f1" />
              <Text style={styles.additionalText}>Siparişlerim</Text>
            </TouchableOpacity>

            <TouchableOpacity
              style={styles.additionalCard}
              onPress={() => navigation.navigate('Profile')}
            >
              <Icon name="account" size={24} color="#6b7280" />
              <Text style={styles.additionalText}>Profil</Text>
            </TouchableOpacity>
          </View>
        </View>
      </ScrollView>
    </SafeAreaView>
  );
};

const styles = StyleSheet.create({
  container: {
    flex: 1,
    backgroundColor: '#f8f9fa',
  },
  scrollView: {
    flex: 1,
  },
  contentContainer: {
    padding: 16,
    paddingBottom: 100, // Bottom nav için alan
  },
  header: {
    marginBottom: 24,
  },
  greeting: {
    fontSize: 28,
    fontWeight: 'bold',
    color: '#1f2937',
    marginBottom: 4,
  },
  subtitle: {
    fontSize: 16,
    color: '#6b7280',
  },
  featuresSection: {
    marginBottom: 24,
  },
  sectionTitle: {
    fontSize: 20,
    fontWeight: 'bold',
    color: '#1f2937',
    marginBottom: 16,
  },
  grid: {
    flexDirection: 'row',
    flexWrap: 'wrap',
    justifyContent: 'space-between',
  },
  card: {
    width: CARD_WIDTH,
    backgroundColor: '#fff',
    borderRadius: 16,
    padding: 16,
    marginBottom: 12,
    borderLeftWidth: 4,
    shadowColor: '#000',
    shadowOffset: {
      width: 0,
      height: 2,
    },
    shadowOpacity: 0.1,
    shadowRadius: 4,
    elevation: 3,
  },
  iconContainer: {
    width: 56,
    height: 56,
    borderRadius: 14,
    justifyContent: 'center',
    alignItems: 'center',
    marginBottom: 12,
  },
  cardTitle: {
    fontSize: 16,
    fontWeight: 'bold',
    color: '#1f2937',
    marginBottom: 4,
  },
  cardSubtitle: {
    fontSize: 13,
    color: '#6b7280',
  },
  aiCard: {
    flexDirection: 'row',
    backgroundColor: '#6366f1',
    borderRadius: 20,
    padding: 20,
    marginBottom: 24,
    alignItems: 'center',
    shadowColor: '#6366f1',
    shadowOffset: {
      width: 0,
      height: 4,
    },
    shadowOpacity: 0.3,
    shadowRadius: 8,
    elevation: 8,
  },
  aiIconContainer: {
    width: 56,
    height: 56,
    borderRadius: 14,
    backgroundColor: 'rgba(255,255,255,0.2)',
    justifyContent: 'center',
    alignItems: 'center',
    marginRight: 16,
  },
  aiText: {
    fontSize: 20,
    fontWeight: 'bold',
    color: '#fff',
  },
  aiContent: {
    flex: 1,
  },
  aiTitle: {
    fontSize: 20,
    fontWeight: 'bold',
    color: '#fff',
    marginBottom: 4,
  },
  aiSubtitle: {
    fontSize: 14,
    color: 'rgba(255,255,255,0.9)',
  },
  additionalSection: {
    marginBottom: 24,
  },
  additionalGrid: {
    flexDirection: 'row',
    flexWrap: 'wrap',
    justifyContent: 'space-between',
  },
  additionalCard: {
    width: CARD_WIDTH,
    backgroundColor: '#fff',
    borderRadius: 12,
    padding: 16,
    alignItems: 'center',
    justifyContent: 'center',
    marginBottom: 12,
    shadowColor: '#000',
    shadowOffset: {
      width: 0,
      height: 2,
    },
    shadowOpacity: 0.1,
    shadowRadius: 4,
    elevation: 3,
  },
  additionalText: {
    fontSize: 13,
    fontWeight: '600',
    color: '#1f2937',
    marginTop: 8,
  },
});

export default HomeScreen;

